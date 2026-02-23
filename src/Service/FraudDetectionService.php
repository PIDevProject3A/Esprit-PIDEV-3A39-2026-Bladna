<?php

namespace App\Service;

use App\Entity\Event;
use App\Entity\Registration;
use App\Entity\User;
use App\Repository\RegistrationRepository;
use Rubix\ML\Datasets\Unlabeled;
use Rubix\ML\Persisters\Filesystem;
use Rubix\ML\AnomalyDetectors\IsolationForest;
use Rubix\ML\PersistentModel;
use Rubix\ML\Serializers\RBX;

class FraudDetectionService
{
    private const MODEL_PATH = 'fraud_model.rbx';
    private const MIN_TRAINING_SAMPLES = 20;
    private const CONTAMINATION = 0.05;
    private const ANOMALY_SCORE_THRESHOLD = 0.5;

    public function __construct(
        private RegistrationRepository $registrationRepository,
        private string $projectDir
    ) {
    }

    /**
     * Vérifie si une inscription est suspecte (fraude/spam).
     *
     * @return array{is_suspicious: bool, score: float, reason: string|null}
     */
    public function checkRegistration(Registration $registration): array
    {
        $user = $registration->getUser();
        $event = $registration->getEvent();
        $amount = (float) $registration->getAmount();
        $now = new \DateTime();

        // Règle : double inscription à des événements à la même date = blocage
        if ($this->registrationRepository->userHasRegistrationOnSameEventDate($user, $event, $registration->getId())) {
            return [
                'is_suspicious' => true,
                'score' => 1.0,
                'reason' => 'Two registrations for events on the same date',
                'block_user' => true,
            ];
        }

        $features = $this->computeFeatures($user, $event, $amount, $now, null);

        $samples = $this->registrationRepository->findAllForFraudTraining();
        if (count($samples) < self::MIN_TRAINING_SAMPLES) {
            return $this->ruleBasedCheck($user, $amount, $features);
        }

        try {
            $model = $this->getOrTrainModel();
            if ($model === null) {
                return $this->ruleBasedCheck($user, $amount, $features);
            }

            $dataset = Unlabeled::quick([$features]);
            $scores = $model->score($dataset);
            $score = $scores[0] ?? 0.0;
            $predictions = $model->predict($dataset);
            $isAnomaly = ($predictions[0] ?? 0) === 1;

            if ($isAnomaly || $score > self::ANOMALY_SCORE_THRESHOLD) {
            return [
                'is_suspicious' => true,
                'score' => $score,
                'reason' => sprintf('AI anomaly score: %.2f (threshold %.2f)', $score, self::ANOMALY_SCORE_THRESHOLD),
                'block_user' => false,
            ];
        }

        return [
            'is_suspicious' => false,
            'score' => $score,
            'reason' => null,
            'block_user' => false,
        ];
        } catch (\Throwable $e) {
            error_log('FraudDetection error: ' . $e->getMessage());
            return $this->ruleBasedCheck($user, $amount, $features);
        }
    }

    /**
     * Règles simples en fallback (peu de données ou erreur ML).
     */
    private function ruleBasedCheck(User $user, float $amount, array $features): array
    {
        $reasons = [];
        $userStats = $this->registrationRepository->getUserRegistrationStats($user);
        $userAvg = $userStats['avg_amount'] ?: 10.0;
        $userCount = $userStats['count'];

        if ($userCount === 0 && $amount > 100) {
            $reasons[] = 'New user with very high amount (' . $amount . ' TND)';
        }
        if ($userAvg > 0 && $amount > $userAvg * 5) {
            $reasons[] = sprintf('Amount %.0f TND far above your average (%.0f TND)', $amount, $userAvg);
        }
        $blockUser = false;
        if (($features[2] ?? 0) >= 5) {
            $reasons[] = 'Too many registrations in the last hour (possible bot)';
            $blockUser = true;
        }
        if ($amount > 500) {
            $reasons[] = 'Unusually high amount';
        }

        return [
            'is_suspicious' => !empty($reasons),
            'score' => !empty($reasons) ? 0.8 : 0.0,
            'reason' => !empty($reasons) ? implode('; ', $reasons) : null,
            'block_user' => $blockUser,
        ];
    }

    /**
     * Calcule le vecteur de features pour une inscription.
     *
     * @return list<float>
     */
    public function computeFeatures(User $user, Event $event, float $amount, \DateTimeInterface $at, ?int $excludeRegistrationId): array
    {
        $userStats = $this->registrationRepository->getUserRegistrationStats($user, $excludeRegistrationId);
        $registrationsLastHour = $this->registrationRepository->countUserRegistrationsInLastHour($user, $at);
        $eventAvgAmount = $this->registrationRepository->getEventAvgAmount($event);

        $userAvg = $userStats['avg_amount'] ?: ($amount ?: 10.0);
        $userCount = $userStats['count'];

        $amountVsUserAvg = $userAvg > 0 ? $amount / $userAvg : 1.0;
        $amountVsEventAvg = $eventAvgAmount > 0 ? $amount / $eventAvgAmount : 1.0;
        $isNewUser = $userCount === 0 ? 1.0 : 0.0;

        return [
            $amount,
            (float) $userCount,
            (float) $registrationsLastHour,
            $userAvg,
            $amountVsUserAvg,
            $amountVsEventAvg,
            $isNewUser,
        ];
    }

    private function getModelPath(): string
    {
        $dir = $this->projectDir . '/var';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir . '/' . self::MODEL_PATH;
    }

    private function getOrTrainModel(): ?object
    {
        $path = $this->getModelPath();
        if (file_exists($path)) {
            try {
                $persister = new Filesystem($path);
                return PersistentModel::load($persister);
            } catch (\Throwable $e) {
                error_log('Fraud model load error: ' . $e->getMessage());
            }
        }
        return $this->trainAndSave();
    }

    /**
     * Entraîne le modèle sur l'historique et le sauvegarde.
     */
    public function trainAndSave(): ?object
    {
        $registrations = $this->registrationRepository->findAllForFraudTraining();
        if (count($registrations) < self::MIN_TRAINING_SAMPLES) {
            return null;
        }

        $samples = [];
        foreach ($registrations as $reg) {
            if (!$reg instanceof Registration) {
                continue;
            }
            $samples[] = $this->computeFeatures(
                $reg->getUser(),
                $reg->getEvent(),
                (float) $reg->getAmount(),
                $reg->getRegistrationDate() ?? new \DateTime(),
                $reg->getId()
            );
        }

        try {
            $dataset = Unlabeled::quick($samples);
            $estimator = new IsolationForest(100, 0.2, self::CONTAMINATION);
            $estimator->train($dataset);
        } catch (\Throwable $e) {
            error_log('Fraud model training error: ' . $e->getMessage());
            return null;
        }

        $persister = new Filesystem($this->getModelPath());
        $model = new PersistentModel($estimator, $persister, new RBX());
        $model->save();

        return $model;
    }
}
