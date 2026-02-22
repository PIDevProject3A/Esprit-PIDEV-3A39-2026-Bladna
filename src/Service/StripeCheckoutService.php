<?php

namespace App\Service;

use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

class StripeCheckoutService
{
    public function __construct(
        private StripeClient $stripe
    ) {
    }

    /**
     * Crée une session Stripe Checkout pour une inscription à un événement.
     *
     * @return array{url: string|null, error: string|null} URL ou message d'erreur
     */
    public function createRegistrationCheckout(
        int $eventId,
        string $eventName,
        int $userId,
        float $amountTnd,
        string $successUrl,
        string $cancelUrl
    ): array {
        // Stripe utilise les centimes pour EUR. On utilise EUR car TND peut ne pas être supporté.
        // Montant : amountTnd (ex: 10.50) → 1050 centimes (= 10.50 EUR)
        $amountCents = (int) round($amountTnd * 100);
        if ($amountCents < 50) {
            $amountCents = 50; // minimum Stripe ~0.50
        }

        try {
            $session = $this->stripe->checkout->sessions->create([
                'mode' => 'payment',
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'eur',
                            'product_data' => [
                                'name' => 'Registration: ' . $eventName,
                                'description' => 'Event registration fee',
                            ],
                            'unit_amount' => $amountCents,
                        ],
                        'quantity' => 1,
                    ],
                ],
                'metadata' => [
                    'event_id' => (string) $eventId,
                    'user_id' => (string) $userId,
                    'amount_tnd' => (string) $amountTnd,
                ],
                'success_url' => $successUrl . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => $cancelUrl,
            ]);

            return ['url' => $session->url, 'error' => null];
        } catch (ApiErrorException $e) {
            error_log('Stripe Checkout error: ' . $e->getMessage());
            return ['url' => null, 'error' => $e->getMessage()];
        }
    }

    /**
     * Récupère une session Stripe et vérifie si le paiement est complet.
     */
    public function getSession(string $sessionId): ?Session
    {
        try {
            return $this->stripe->checkout->sessions->retrieve($sessionId);
        } catch (ApiErrorException $e) {
            error_log('Stripe retrieve session error: ' . $e->getMessage());
            return null;
        }
    }

    public function isPaymentComplete(?Session $session): bool
    {
        return $session !== null && $session->payment_status === 'paid';
    }
}
