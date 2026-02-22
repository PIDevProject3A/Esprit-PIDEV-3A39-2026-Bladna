<?php

namespace App\Command;

use App\Repository\EventRepository;
use App\Repository\RegistrationRepository;
use App\Service\AzureEmailService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:event-reminder',
    description: 'Sends email reminders to registered users for events happening tomorrow (J-1)',
)]
class EventReminderCommand extends Command
{
    public function __construct(
        private EventRepository $eventRepository,
        private RegistrationRepository $registrationRepository,
        private AzureEmailService $emailService,
        private string $azureEmailSender
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption(
            'date',
            null,
            InputOption::VALUE_OPTIONAL,
            'Test with this date (Y-m-d). Example: --date=2026-02-10 to send reminders for events on that day'
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $dateOption = $input->getOption('date');
        if ($dateOption !== null && $dateOption !== '') {
            $testDate = \DateTime::createFromFormat('Y-m-d', $dateOption);
            if ($testDate === false) {
                $io->error('Invalid --date. Use Y-m-d, e.g. 2026-02-10');
                return Command::FAILURE;
            }
            $events = $this->eventRepository->findEventsOnDate($testDate);
            $io->note('Test mode: events on ' . $testDate->format('d/m/Y'));
        } else {
            $events = $this->eventRepository->findEventsTomorrow();
        }

        if (empty($events)) {
            $io->success('No events scheduled for tomorrow. No emails sent.');
            return Command::SUCCESS;
        }

        $io->title('Event reminder (J-1)');
        $io->text('Events tomorrow: ' . count($events));

        $sent = 0;
        $failed = 0;

        foreach ($events as $event) {
            $registrations = $this->registrationRepository->findByEvent($event);

            if (empty($registrations)) {
                $io->text('  → ' . $event->getName() . ': no registrations.');
                continue;
            }

            $eventDateFormatted = $event->getEventDate() !== null
                ? $event->getEventDate()->format('d/m/Y H:i')
                : '';
            $eventLocation = $event->getLocation() ?? '';
            $eventDescription = $event->getDescription();

            foreach ($registrations as $registration) {
                $user = $registration->getUser();
                if ($user === null) {
                    continue;
                }

                $email = $user->getEmail();
                if ($email === null || $email === '') {
                    continue;
                }

                $name = trim(($user->getFirstName() ?? '') . ' ' . ($user->getLastName() ?? ''));
                if ($name === '') {
                    $name = 'Participant';
                }

                $ok = $this->emailService->sendEventReminderEmail(
                    $email,
                    $name,
                    $event->getName(),
                    $eventDateFormatted,
                    $eventLocation,
                    $eventDescription,
                    $this->azureEmailSender
                );

                if ($ok) {
                    $sent++;
                    $io->text('  ✓ ' . $event->getName() . ' → ' . $email);
                } else {
                    $failed++;
                    $io->warning('  ✗ Failed: ' . $event->getName() . ' → ' . $email);
                }
            }
        }

        $io->newLine();
        $io->success("Done. Sent: {$sent}, Failed: {$failed}.");

        return Command::SUCCESS;
    }
}
