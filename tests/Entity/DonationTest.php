<?php

namespace App\Tests\Entity;

use App\Entity\Donation;
use App\Entity\User;
use App\Enum\DonationType;
use App\Enum\TransactionStatus;
use PHPUnit\Framework\TestCase;

class DonationTest extends TestCase
{
    private Donation $donation;

    protected function setUp(): void
    {
        $this->donation = new Donation();
    }

    public function testGetIdReturnsNullByDefault(): void
    {
        $this->assertNull($this->donation->getId());
    }

    public function testSetAndGetUser(): void
    {
        $user = $this->createMock(User::class);
        
        $result = $this->donation->setUser($user);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame($user, $this->donation->getUser());
    }

    public function testSetUserToNull(): void
    {
        $this->donation->setUser(null);
        
        $this->assertNull($this->donation->getUser());
    }

    public function testSetAndGetAmount(): void
    {
        $result = $this->donation->setAmount('100.50');
        
        $this->assertSame($this->donation, $result);
        $this->assertSame('100.50', $this->donation->getAmount());
    }

    public function testGetAmountReturnsNullByDefault(): void
    {
        $this->assertNull($this->donation->getAmount());
    }

    public function testSetAndGetDonationType(): void
    {
        $result = $this->donation->setDonationType(DonationType::MONEY);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame(DonationType::MONEY, $this->donation->getDonationType());
    }

    public function testSetAndGetDonationTypeGoods(): void
    {
        $this->donation->setDonationType(DonationType::GOODS);
        
        $this->assertSame(DonationType::GOODS, $this->donation->getDonationType());
    }

    public function testSetAndGetDonationTypeServices(): void
    {
        $this->donation->setDonationType(DonationType::SERVICES);
        
        $this->assertSame(DonationType::SERVICES, $this->donation->getDonationType());
    }

    public function testSetAndGetDonationDate(): void
    {
        $date = new \DateTime('2026-03-01');
        
        $result = $this->donation->setDonationDate($date);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame($date, $this->donation->getDonationDate());
    }

    public function testSetAndGetTransactionStatusPending(): void
    {
        $result = $this->donation->setTransactionStatus(TransactionStatus::PENDING);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame(TransactionStatus::PENDING, $this->donation->getTransactionStatus());
    }

    public function testSetAndGetTransactionStatusCompleted(): void
    {
        $this->donation->setTransactionStatus(TransactionStatus::COMPLETED);
        
        $this->assertSame(TransactionStatus::COMPLETED, $this->donation->getTransactionStatus());
    }

    // Goods donation tests
    public function testSetAndGetGoodsType(): void
    {
        $result = $this->donation->setGoodsType('Electronics');
        
        $this->assertSame($this->donation, $result);
        $this->assertSame('Electronics', $this->donation->getGoodsType());
    }

    public function testSetGoodsTypeToNull(): void
    {
        $this->donation->setGoodsType(null);
        
        $this->assertNull($this->donation->getGoodsType());
    }

    public function testSetAndGetGoodsDescription(): void
    {
        $description = 'Used laptop in good condition';
        
        $result = $this->donation->setGoodsDescription($description);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame($description, $this->donation->getGoodsDescription());
    }

    public function testSetAndGetGoodsQuantity(): void
    {
        $result = $this->donation->setGoodsQuantity(5);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame(5, $this->donation->getGoodsQuantity());
    }

    public function testSetAndGetGoodsCondition(): void
    {
        $result = $this->donation->setGoodsCondition('Good');
        
        $this->assertSame($this->donation, $result);
        $this->assertSame('Good', $this->donation->getGoodsCondition());
    }

    public function testSetAndGetEstimatedValue(): void
    {
        $result = $this->donation->setEstimatedValue('250.00');
        
        $this->assertSame($this->donation, $result);
        $this->assertSame('250.00', $this->donation->getEstimatedValue());
    }

    // Services donation tests
    public function testSetAndGetServiceType(): void
    {
        $result = $this->donation->setServiceType('Consulting');
        
        $this->assertSame($this->donation, $result);
        $this->assertSame('Consulting', $this->donation->getServiceType());
    }

    public function testSetAndGetServiceDescription(): void
    {
        $description = 'Web development services';
        
        $result = $this->donation->setServiceDescription($description);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame($description, $this->donation->getServiceDescription());
    }

    public function testSetAndGetEstimatedHours(): void
    {
        $result = $this->donation->setEstimatedHours(10);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame(10, $this->donation->getEstimatedHours());
    }

    public function testSetAndGetSkills(): void
    {
        $skills = 'PHP, Symfony, JavaScript';
        
        $result = $this->donation->setSkills($skills);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame($skills, $this->donation->getSkills());
    }

    public function testSetAndGetAvailabilityDate(): void
    {
        $date = new \DateTime('2026-04-01');
        
        $result = $this->donation->setAvailabilityDate($date);
        
        $this->assertSame($this->donation, $result);
        $this->assertSame($date, $this->donation->getAvailabilityDate());
    }

    public function testSetAvailabilityDateToNull(): void
    {
        $this->donation->setAvailabilityDate(null);
        
        $this->assertNull($this->donation->getAvailabilityDate());
    }

    // Integration test for complete donation
    public function testCompleteDonationCreation(): void
    {
        $user = $this->createMock(User::class);
        $date = new \DateTime('2026-03-01');

        $this->donation
            ->setUser($user)
            ->setAmount('500.00')
            ->setDonationType(DonationType::MONEY)
            ->setDonationDate($date)
            ->setTransactionStatus(TransactionStatus::COMPLETED);

        $this->assertSame($user, $this->donation->getUser());
        $this->assertSame('500.00', $this->donation->getAmount());
        $this->assertSame(DonationType::MONEY, $this->donation->getDonationType());
        $this->assertSame($date, $this->donation->getDonationDate());
        $this->assertSame(TransactionStatus::COMPLETED, $this->donation->getTransactionStatus());
    }

    public function testGoodsDonationCreation(): void
    {
        $user = $this->createMock(User::class);
        $date = new \DateTime('2026-03-01');

        $this->donation
            ->setUser($user)
            ->setDonationType(DonationType::GOODS)
            ->setDonationDate($date)
            ->setTransactionStatus(TransactionStatus::PENDING)
            ->setGoodsType('Clothing')
            ->setGoodsDescription('Winter clothes in good condition')
            ->setGoodsQuantity(10)
            ->setGoodsCondition('Good')
            ->setEstimatedValue('200.00');

        $this->assertSame(DonationType::GOODS, $this->donation->getDonationType());
        $this->assertSame('Clothing', $this->donation->getGoodsType());
        $this->assertSame(10, $this->donation->getGoodsQuantity());
        $this->assertSame('200.00', $this->donation->getEstimatedValue());
    }

    public function testServicesDonationCreation(): void
    {
        $user = $this->createMock(User::class);
        $date = new \DateTime('2026-03-01');
        $availabilityDate = new \DateTime('2026-04-01');

        $this->donation
            ->setUser($user)
            ->setDonationType(DonationType::SERVICES)
            ->setDonationDate($date)
            ->setTransactionStatus(TransactionStatus::PENDING)
            ->setServiceType('Teaching')
            ->setServiceDescription('Free tutoring for students')
            ->setEstimatedHours(20)
            ->setSkills('Mathematics, Physics')
            ->setAvailabilityDate($availabilityDate);

        $this->assertSame(DonationType::SERVICES, $this->donation->getDonationType());
        $this->assertSame('Teaching', $this->donation->getServiceType());
        $this->assertSame(20, $this->donation->getEstimatedHours());
        $this->assertSame($availabilityDate, $this->donation->getAvailabilityDate());
    }
}
