<?php

namespace App\Tests\Enum;

use App\Enum\PaymentMethod;
use PHPUnit\Framework\TestCase;

class PaymentMethodTest extends TestCase
{
    /**
     * Test that PaymentMethod enum has CREDIT_CARD value
     */
    public function testPaymentMethodHasCreditCardValue(): void
    {
        $this->assertEquals(PaymentMethod::CREDIT_CARD, PaymentMethod::CREDIT_CARD);
    }

    /**
     * Test that PaymentMethod enum has CASH value
     */
    public function testPaymentMethodHasCashValue(): void
    {
        $this->assertEquals(PaymentMethod::CASH, PaymentMethod::CASH);
    }

    /**
     * Test PaymentMethod can be created from Credit Card string
     */
    public function testPaymentMethodCanBeCreatedFromCreditCardString(): void
    {
        $method = PaymentMethod::from('Credit Card');
        $this->assertEquals(PaymentMethod::CREDIT_CARD, $method);
    }

    /**
     * Test PaymentMethod can be created from Cash string
     */
    public function testPaymentMethodCanBeCreatedFromCashString(): void
    {
        $method = PaymentMethod::from('Cash');
        $this->assertEquals(PaymentMethod::CASH, $method);
    }

    /**
     * Test PaymentMethod value returns correct string for credit card
     */
    public function testPaymentMethodValueIsCreditCard(): void
    {
        $this->assertEquals('Credit Card', PaymentMethod::CREDIT_CARD->value);
    }

    /**
     * Test PaymentMethod value returns correct string for cash
     */
    public function testPaymentMethodValueIsCash(): void
    {
        $this->assertEquals('Cash', PaymentMethod::CASH->value);
    }

    /**
     * Test all PaymentMethod values are defined
     */
    public function testAllPaymentMethodsAreDefined(): void
    {
        $allMethods = PaymentMethod::cases();
        $this->assertCount(2, $allMethods);
        $this->assertContains(PaymentMethod::CREDIT_CARD, $allMethods);
        $this->assertContains(PaymentMethod::CASH, $allMethods);
    }
}
