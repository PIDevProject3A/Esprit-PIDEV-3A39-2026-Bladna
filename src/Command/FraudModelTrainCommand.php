<?php

namespace App\Command;

use App\Service\FraudDetectionService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:fraud-model:train',
    description: 'Train the AI fraud detection model on registration history',
)]
class FraudModelTrainCommand extends Command
{
    public function __construct(
        private FraudDetectionService $fraudDetection
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $model = $this->fraudDetection->trainAndSave();
        if ($model === null) {
            $io->warning('Not enough registrations to train (minimum 20 required).');
            return Command::FAILURE;
        }

        $io->success('Fraud detection model trained and saved successfully.');
        return Command::SUCCESS;
    }
}
