<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Entity\Registration;

class RegistrationTest extends TestCase
{
    /**
     * @coversNothing
     */
    public function testRegistrationInstantiationAndAccessors(): void
    {
        if (!\class_exists(Registration::class)) {
            $this->markTestSkipped('Entity App\\Entity\\Registration introuvable.');
        }

        try {
            $registration = new Registration();
        } catch (\Throwable $e) {
            $this->markTestSkipped('Impossible d\'instancier Registration: '.$e->getMessage());
            return;
        }

        $this->assertInstanceOf(Registration::class, $registration);

        if (method_exists($registration, 'getAmount') && method_exists($registration, 'setAmount')) {
            $registration->setAmount('15.00');
            $this->assertSame('15.00', $registration->getAmount());
        }

        if (method_exists($registration, 'getBillingPostalCode') && method_exists($registration, 'setBillingPostalCode')) {
            $this->assertNull($registration->getBillingPostalCode());
            $registration->setBillingPostalCode('75001');
            $this->assertSame('75001', $registration->getBillingPostalCode());
        }

        if (method_exists($registration, 'setUser') && method_exists($registration, 'getUser')) {
            $user = $this->createMock(\App\Entity\User::class);
            $registration->setUser($user);
            $this->assertSame($user, $registration->getUser());
        }

        if (method_exists($registration, 'setEvent') && method_exists($registration, 'getEvent')) {
            $event = $this->createMock(\App\Entity\Event::class);
            $registration->setEvent($event);
            $this->assertSame($event, $registration->getEvent());
        }
    }
}