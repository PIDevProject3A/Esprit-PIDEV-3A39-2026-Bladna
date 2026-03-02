<?php

namespace App\Tests\Service;

use App\Entity\Donation;
use App\Entity\User;
use App\Enum\DonationType;
use App\Enum\TransactionStatus;
use App\Service\DonationPdfService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Twig\Environment;

class DonationPdfServiceTest extends TestCase
{
    private DonationPdfService $service;
    /** @var Environment&MockObject */
    private Environment $twig;

    protected function setUp(): void
    {
        $this->twig = $this->createMock(Environment::class);
        $this->service = new DonationPdfService($this->twig);
    }

    public function testGetFilenameForMoneyDonation(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        
        $filename = $this->service->getFilename($donation);
        
        $this->assertStringContainsString('donation-money-', $filename);
        $this->assertStringContainsString('-1.pdf', $filename);
    }

    public function testGetFilenameForGoodsDonation(): void
    {
        $donation = $this->createDonation(DonationType::GOODS, 2);
        
        $filename = $this->service->getFilename($donation);
        
        $this->assertStringContainsString('donation-goods-', $filename);
        $this->assertStringContainsString('-2.pdf', $filename);
    }

    public function testGetFilenameForServicesDonation(): void
    {
        $donation = $this->createDonation(DonationType::SERVICES, 3);
        
        $filename = $this->service->getFilename($donation);
        
        $this->assertStringContainsString('donation-services-', $filename);
        $this->assertStringContainsString('-3.pdf', $filename);
    }

    public function testGetFilenameContainsDateFormat(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        $donation->setDonationDate(new \DateTime('2026-03-01'));
        
        $filename = $this->service->getFilename($donation);
        
        $this->assertStringContainsString('2026-03-01', $filename);
    }

    public function testGetDonationDetailsForMoneyDonation(): void
    {
        $user = $this->createUser('John', 'Doe', 'john@example.com');
        $donation = $this->createDonation(DonationType::MONEY, 1, $user);
        $donation->setAmount('500.00');
        
        $details = $this->service->getDonationDetails($donation);
        
        $this->assertSame('Money', $details['type']);
        $this->assertSame('500.00', $details['amount']);
        $this->assertSame('$500.00', $details['formattedAmount']);
        $this->assertSame('John Doe', $details['donorName']);
        $this->assertSame('john@example.com', $details['donorEmail']);
    }

    public function testGetDonationDetailsForGoodsDonation(): void
    {
        $user = $this->createUser('Jane', 'Smith', 'jane@example.com');
        $donation = $this->createDonation(DonationType::GOODS, 2, $user);
        $donation->setGoodsType('Electronics');
        $donation->setGoodsDescription('Used laptop');
        $donation->setGoodsQuantity(1);
        $donation->setGoodsCondition('Good');
        $donation->setEstimatedValue('250.00');
        
        $details = $this->service->getDonationDetails($donation);
        
        $this->assertSame('Goods', $details['type']);
        $this->assertSame('Electronics', $details['goodsType']);
        $this->assertSame('Used laptop', $details['goodsDescription']);
        $this->assertSame(1, $details['goodsQuantity']);
        $this->assertSame('Good', $details['goodsCondition']);
        $this->assertSame('250.00', $details['estimatedValue']);
        $this->assertSame('$250.00', $details['formattedEstimatedValue']);
    }

    public function testGetDonationDetailsForServicesDonation(): void
    {
        $user = $this->createUser('Bob', 'Wilson', 'bob@example.com');
        $donation = $this->createDonation(DonationType::SERVICES, 3, $user);
        $donation->setServiceType('Consulting');
        $donation->setServiceDescription('Web development services');
        $donation->setEstimatedHours(20);
        $donation->setSkills('PHP, Symfony, JavaScript');
        $donation->setAvailabilityDate(new \DateTime('2026-04-01'));
        
        $details = $this->service->getDonationDetails($donation);
        
        $this->assertSame('Services', $details['type']);
        $this->assertSame('Consulting', $details['serviceType']);
        $this->assertSame('Web development services', $details['serviceDescription']);
        $this->assertSame(20, $details['estimatedHours']);
        $this->assertSame('PHP, Symfony, JavaScript', $details['skills']);
        $this->assertSame('April 1, 2026', $details['availabilityDate']);
    }

    public function testGetDonationDetailsWithPendingStatus(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        $donation->setTransactionStatus(TransactionStatus::PENDING);
        
        $details = $this->service->getDonationDetails($donation);
        
        $this->assertSame('Pending', $details['status']);
    }

    public function testGetDonationDetailsWithCompletedStatus(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        $donation->setTransactionStatus(TransactionStatus::COMPLETED);
        
        $details = $this->service->getDonationDetails($donation);
        
        $this->assertSame('Completed', $details['status']);
    }

    public function testGetDonationDetailsForAnonymousUser(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        
        $details = $this->service->getDonationDetails($donation);
        
        $this->assertArrayNotHasKey('donorName', $details);
        $this->assertArrayNotHasKey('donorEmail', $details);
    }

    public function testGetDonationDetailsFormatsDateCorrectly(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        $donation->setDonationDate(new \DateTime('2026-03-15'));
        
        $details = $this->service->getDonationDetails($donation);
        
        $this->assertSame('March 15, 2026', $details['date']);
    }

    public function testRenderHtmlCallsTwigWithCorrectParameters(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        $donation->setAmount('100.00');
        
        $this->twig
            ->expects($this->once())
            ->method('render')
            ->with(
                'Authentification/donation/pdf.html.twig',
                $this->callback(function ($params) {
                    return isset($params['donation']) 
                        && isset($params['donationDetails'])
                        && $params['donationDetails']['type'] === 'Money';
                })
            )
            ->willReturn('<html></html>');
        
        $this->service->renderHtml($donation);
    }

    public function testGeneratePdfCallsTwigRender(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        $donation->setAmount('100.00');
        
        $this->twig
            ->expects($this->once())
            ->method('render')
            ->willReturn($this->getMinimalHtml());
        
        $pdf = $this->service->generatePdf($donation);
        
        $this->assertNotEmpty($pdf);
        // PDF should start with %PDF
        $this->assertStringStartsWith('%PDF', $pdf);
    }

    public function testGeneratePdfReturnsValidPdfContent(): void
    {
        $donation = $this->createDonation(DonationType::MONEY, 1);
        $donation->setAmount('250.00');
        
        $this->twig
            ->method('render')
            ->willReturn($this->getMinimalHtml());
        
        $pdf = $this->service->generatePdf($donation);
        
        // Verify it's a valid PDF by checking magic bytes
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertStringContainsString('%%EOF', $pdf);
    }

    /**
     * @dataProvider donationTypeProvider
     */
    public function testGetFilenameForDifferentTypes(DonationType $type, string $expectedTypeInFilename): void
    {
        $donation = $this->createDonation($type, 1);
        
        $filename = $this->service->getFilename($donation);
        
        $this->assertStringContainsString($expectedTypeInFilename, $filename);
    }

    /**
     * @return array<string, array{DonationType, string}>
     */
    public static function donationTypeProvider(): array
    {
        return [
            'Money' => [DonationType::MONEY, 'money'],
            'Goods' => [DonationType::GOODS, 'goods'],
            'Services' => [DonationType::SERVICES, 'services'],
        ];
    }

    /**
     * @dataProvider amountProvider
     */
    public function testFormattedAmountFormatting(string $amount, string $expectedFormatted): void
    {
        $user = $this->createUser('Test', 'User', 'test@example.com');
        $donation = $this->createDonation(DonationType::MONEY, 1, $user);
        $donation->setAmount($amount);
        
        $details = $this->service->getDonationDetails($donation);
        
        $this->assertSame($expectedFormatted, $details['formattedAmount']);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function amountProvider(): array
    {
        return [
            'simple amount' => ['100.00', '$100.00'],
            'large amount' => ['1000.00', '$1,000.00'],
            'very large amount' => ['10000.50', '$10,000.50'],
            'small amount' => ['5.99', '$5.99'],
        ];
    }

    private function createDonation(DonationType $type, int $id, ?User $user = null): Donation
    {
        $donation = new Donation();
        $donation->setDonationType($type);
        $donation->setTransactionStatus(TransactionStatus::PENDING);
        $donation->setDonationDate(new \DateTime());
        
        if ($user) {
            $donation->setUser($user);
        }
        
        // Use reflection to set the ID for testing purposes
        $reflection = new \ReflectionClass($donation);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($donation, $id);
        
        return $donation;
    }

    private function createUser(string $firstName, string $lastName, string $email): User
    {
        $user = $this->getMockBuilder(User::class)
            ->disableOriginalConstructor()
            ->getMock();
        
        $user->method('getFirstName')->willReturn($firstName);
        $user->method('getLastName')->willReturn($lastName);
        $user->method('getEmail')->willReturn($email);
        
        return $user;
    }

    private function getMinimalHtml(): string
    {
        return '<!DOCTYPE html><html><head><title>Test</title></head><body><p>Test PDF</p></body></html>';
    }
}
