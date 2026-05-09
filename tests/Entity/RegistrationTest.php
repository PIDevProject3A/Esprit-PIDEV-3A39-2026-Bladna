<?php

namespace App\Tests\Entity;

use App\Entity\Registration;
use App\Entity\User;
use App\Entity\Event;
use App\Enum\PaymentMethod;
use App\Enum\EventStatus;
use PHPUnit\Framework\TestCase;

class RegistrationTest extends TestCase
{
    private Registration $registration;
    private User $user;
    private Event $event;

    protected function setUp(): void
    {
        $this->registration = new Registration();
        
        $this->user = new User();
        $this->user->setEmail('john.doe@example.com');
        $this->user->setFirstName('John');
        $this->user->setLastName('Doe');

        $this->event = new Event();
        $this->event->setName('Tree Planting Event');
        $this->event->setStatus(EventStatus::PLANNED);
    }

    /**
     * Test creating a registration with all required fields
     */
    public function testCreateRegistration(): void
    {
        $registrationDate = new \DateTime('2026-03-01 14:30:00');

        $this->registration->setUser($this->user);
        $this->registration->setEvent($this->event);
        $this->registration->setRegistrationDate($registrationDate);
        $this->registration->setAmount('50.00');
        $this->registration->setPaymentMethod(PaymentMethod::CREDIT_CARD);
        $this->registration->setCardholderName('John Doe');
        $this->registration->setBillingCountry('Tunisia');
        $this->registration->setBillingLine1('123 Main Street');
        $this->registration->setBillingCity('Tunis');
        $this->registration->setBillingPostalCode('1000');

        $this->assertSame($this->user, $this->registration->getUser());
        $this->assertSame($this->event, $this->registration->getEvent());
        $this->assertSame($registrationDate, $this->registration->getRegistrationDate());
        $this->assertEquals('50.00', $this->registration->getAmount());
        $this->assertEquals(PaymentMethod::CREDIT_CARD, $this->registration->getPaymentMethod());
        $this->assertEquals('John Doe', $this->registration->getCardholderName());
        $this->assertEquals('Tunisia', $this->registration->getBillingCountry());
        $this->assertEquals('123 Main Street', $this->registration->getBillingLine1());
        $this->assertEquals('Tunis', $this->registration->getBillingCity());
        $this->assertEquals('1000', $this->registration->getBillingPostalCode());
    }

    /**
     * Test registration with credit card payment
     */
    public function testRegistrationWithCreditCard(): void
    {
        $this->registration->setUser($this->user);
        $this->registration->setEvent($this->event);
        $this->registration->setPaymentMethod(PaymentMethod::CREDIT_CARD);

        $this->assertEquals(PaymentMethod::CREDIT_CARD, $this->registration->getPaymentMethod());
    }

    /**
     * Test registration with cash payment
     */
    public function testRegistrationWithCash(): void
    {
        $this->registration->setPaymentMethod(PaymentMethod::CASH);

        $this->assertEquals(PaymentMethod::CASH, $this->registration->getPaymentMethod());
    }

    /**
     * Test registration amount handling
     */
    public function testRegistrationAmount(): void
    {
        $this->registration->setAmount('100.50');

        $this->assertEquals('100.50', $this->registration->getAmount());
    }

    /**
     * Test registration date is timestamps properly
     */
    public function testRegistrationDate(): void
    {
        $date = new \DateTime('2026-02-28 09:30:00');
        $this->registration->setRegistrationDate($date);

        $this->assertEquals($date->getTimestamp(), $this->registration->getRegistrationDate()->getTimestamp());
    }

    /**
     * Test registration with optional billing address line 2
     */
    public function testRegistrationBillingLine2Optional(): void
    {
        $this->registration->setBillingLine2(null);

        $this->assertNull($this->registration->getBillingLine2());
    }

    /**
     * Test registration with cardholder name
     */
    public function testRegistrationWithCardholderName(): void
    {
        $this->registration->setCardholderName('Jane Smith');

        $this->assertEquals('Jane Smith', $this->registration->getCardholderName());
    }

    /**
     * Test registration can be created for a user and event
     */
    public function testRegistrationLinksUserToEvent(): void
    {
        $this->registration->setUser($this->user);
        $this->registration->setEvent($this->event);

        $this->assertSame($this->user, $this->registration->getUser());
        $this->assertSame($this->event, $this->registration->getEvent());
    }

    /**
     * Test registration stores full billing address
     */
    public function testRegistrationCompleteBillingAddress(): void
    {
        $this->registration->setBillingLine1('456 Oak Avenue');
        $this->registration->setBillingLine2('Suite 200');
        $this->registration->setCardholderName('Alice Johnson');
        $this->registration->setBillingCity('Sfax');
        $this->registration->setBillingPostalCode('3000');
        $this->registration->setBillingCountry('Tunisia');

        $this->assertEquals('456 Oak Avenue', $this->registration->getBillingLine1());
        $this->assertEquals('Suite 200', $this->registration->getBillingLine2());
        $this->assertEquals('Alice Johnson', $this->registration->getCardholderName());
        $this->assertEquals('Sfax', $this->registration->getBillingCity());
        $this->assertEquals('3000', $this->registration->getBillingPostalCode());
        $this->assertEquals('Tunisia', $this->registration->getBillingCountry());
    }
}
