<?php

namespace App\Command;

use App\Service\AzureEmailService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:test-azure-email',
    description: 'Test Azure Communication Services email sending',
)]
class TestAzureEmailCommand extends Command
{
    public function __construct(
        private AzureEmailService $emailService,
        private string $azureEmailSender
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'Email address to send test email to');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');

        $io->title('Testing Azure Communication Services Email');
        $io->text('Sending test email to: ' . $email);
        $io->text('Sender: ' . $this->azureEmailSender);

        $subject = 'Test Email - Bladna Password Reset';
        $htmlContent = '<html><body><h1>Test Email</h1><p>This is a test email from Bladna application using Azure Communication Services.</p><p>If you received this, the email service is working correctly!</p></body></html>';

        $result = $this->emailService->sendEmailWithDebug(
            $email,
            $subject,
            $htmlContent,
            $this->azureEmailSender
        );

        $io->section('API Response');
        $io->text('URL: ' . $result['url']);
        $io->text('Status Code: ' . $result['status_code']);
        $io->text('Response: ' . $result['response']);

        if ($result['success']) {
            $io->success('Email sent successfully!');
            return Command::SUCCESS;
        } else {
            $io->error('Failed to send email.');
            
            if ($result['status_code'] === 404) {
                $io->warning([
                    'HTTP 404 indicates the Email service is not enabled on your Azure Communication Services resource.',
                    '',
                    'To fix this, you need to:',
                    '1. Go to Azure Portal > Your Communication Services resource',
                    '2. Click on "Email" > "Domains" in the left menu',
                    '3. Add and verify a domain (or use Azure-managed domain)',
                    '4. Note the sender address format: DoNotReply@<your-domain>',
                    '5. Update AZURE_COMMUNICATION_SENDER in .env with the correct sender',
                ]);
            } elseif ($result['status_code'] === 401) {
                $io->warning('HTTP 401 indicates authentication failed. Check your access key.');
            }
            
            return Command::FAILURE;
        }
    }
}
