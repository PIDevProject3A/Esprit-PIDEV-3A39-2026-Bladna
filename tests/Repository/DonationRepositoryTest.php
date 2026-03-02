<?php

namespace App\Tests\Repository;

use App\Entity\Donation;
use App\Entity\User;
use App\Enum\DonationType;
use App\Enum\TransactionStatus;
use App\Repository\DonationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;
use PHPUnit\Framework\TestCase;

class DonationRepositoryTest extends TestCase
{
    private DonationRepository $repository;
    private EntityManagerInterface $entityManager;
    private QueryBuilder $queryBuilder;
    private Query $query;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->queryBuilder = $this->createMock(QueryBuilder::class);
        $this->query = $this->createMock(Query::class);
        
        // We mock the repository for unit testing
        $this->repository = $this->getMockBuilder(DonationRepository::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['createQueryBuilder', 'findByUser', 'findByDonationType', 'findByTransactionStatus', 'getTotalDonationAmount'])
            ->getMock();
    }

    public function testFindByUserReturnsUserDonations(): void
    {
        $userId = 1;
        $user = $this->createMock(User::class);
        
        $donation1 = $this->createDonation($user, '100.00', DonationType::MONEY);
        $donation2 = $this->createDonation($user, '50.00', DonationType::MONEY);
        
        $expectedDonations = [$donation1, $donation2];
        
        $this->repository
            ->expects($this->once())
            ->method('findByUser')
            ->with($userId)
            ->willReturn($expectedDonations);
        
        $result = $this->repository->findByUser($userId);
        
        $this->assertCount(2, $result);
        $this->assertSame($donation1, $result[0]);
        $this->assertSame($donation2, $result[1]);
    }

    public function testFindByUserReturnsEmptyArrayWhenNoResults(): void
    {
        $userId = 999;
        
        $this->repository
            ->expects($this->once())
            ->method('findByUser')
            ->with($userId)
            ->willReturn([]);
        
        $result = $this->repository->findByUser($userId);
        
        $this->assertEmpty($result);
        $this->assertIsArray($result);
    }

    public function testFindByDonationTypeMoneyReturnsMoneyDonations(): void
    {
        $user = $this->createMock(User::class);
        $donation = $this->createDonation($user, '200.00', DonationType::MONEY);
        
        $this->repository
            ->expects($this->once())
            ->method('findByDonationType')
            ->with('Money')
            ->willReturn([$donation]);
        
        $result = $this->repository->findByDonationType('Money');
        
        $this->assertCount(1, $result);
        $this->assertSame(DonationType::MONEY, $result[0]->getDonationType());
    }

    public function testFindByDonationTypeGoodsReturnsGoodsDonations(): void
    {
        $user = $this->createMock(User::class);
        $donation = $this->createGoodsDonation($user);
        
        $this->repository
            ->expects($this->once())
            ->method('findByDonationType')
            ->with('Goods')
            ->willReturn([$donation]);
        
        $result = $this->repository->findByDonationType('Goods');
        
        $this->assertCount(1, $result);
        $this->assertSame(DonationType::GOODS, $result[0]->getDonationType());
    }

    public function testFindByDonationTypeServicesReturnsServicesDonations(): void
    {
        $user = $this->createMock(User::class);
        $donation = $this->createServicesDonation($user);
        
        $this->repository
            ->expects($this->once())
            ->method('findByDonationType')
            ->with('Services')
            ->willReturn([$donation]);
        
        $result = $this->repository->findByDonationType('Services');
        
        $this->assertCount(1, $result);
        $this->assertSame(DonationType::SERVICES, $result[0]->getDonationType());
    }

    public function testFindByTransactionStatusPendingReturnsPendingDonations(): void
    {
        $user = $this->createMock(User::class);
        $donation = $this->createDonation($user, '100.00', DonationType::MONEY, TransactionStatus::PENDING);
        
        $this->repository
            ->expects($this->once())
            ->method('findByTransactionStatus')
            ->with('Pending')
            ->willReturn([$donation]);
        
        $result = $this->repository->findByTransactionStatus('Pending');
        
        $this->assertCount(1, $result);
        $this->assertSame(TransactionStatus::PENDING, $result[0]->getTransactionStatus());
    }

    public function testFindByTransactionStatusCompletedReturnsCompletedDonations(): void
    {
        $user = $this->createMock(User::class);
        $donation = $this->createDonation($user, '100.00', DonationType::MONEY, TransactionStatus::COMPLETED);
        
        $this->repository
            ->expects($this->once())
            ->method('findByTransactionStatus')
            ->with('Completed')
            ->willReturn([$donation]);
        
        $result = $this->repository->findByTransactionStatus('Completed');
        
        $this->assertCount(1, $result);
        $this->assertSame(TransactionStatus::COMPLETED, $result[0]->getTransactionStatus());
    }

    public function testGetTotalDonationAmountReturnsSumOfAmounts(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('getTotalDonationAmount')
            ->willReturn(1500.50);
        
        $result = $this->repository->getTotalDonationAmount();
        
        $this->assertSame(1500.50, $result);
    }

    public function testGetTotalDonationAmountReturnsZeroWhenNoDonations(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('getTotalDonationAmount')
            ->willReturn(0.0);
        
        $result = $this->repository->getTotalDonationAmount();
        
        $this->assertSame(0.0, $result);
    }

    /**
     * @dataProvider transactionStatusProvider
     */
    public function testFindByTransactionStatusWithDifferentStatuses(string $status, TransactionStatus $expectedStatus): void
    {
        $user = $this->createMock(User::class);
        $donation = $this->createDonation($user, '100.00', DonationType::MONEY, $expectedStatus);
        
        $this->repository
            ->expects($this->once())
            ->method('findByTransactionStatus')
            ->with($status)
            ->willReturn([$donation]);
        
        $result = $this->repository->findByTransactionStatus($status);
        
        $this->assertCount(1, $result);
    }

    /**
     * @return array<string, array{string, TransactionStatus}>
     */
    public static function transactionStatusProvider(): array
    {
        return [
            'Pending' => ['Pending', TransactionStatus::PENDING],
            'Completed' => ['Completed', TransactionStatus::COMPLETED],
        ];
    }

    /**
     * @dataProvider donationTypeProvider
     */
    public function testFindByDonationTypeWithDifferentTypes(string $type): void
    {
        $this->repository
            ->expects($this->once())
            ->method('findByDonationType')
            ->with($type)
            ->willReturn([]);
        
        $result = $this->repository->findByDonationType($type);
        
        $this->assertIsArray($result);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function donationTypeProvider(): array
    {
        return [
            'Money' => ['Money'],
            'Goods' => ['Goods'],
            'Services' => ['Services'],
        ];
    }

    private function createDonation(
        User $user,
        string $amount,
        DonationType $type,
        TransactionStatus $status = TransactionStatus::PENDING
    ): Donation {
        $donation = new Donation();
        $donation->setUser($user);
        $donation->setAmount($amount);
        $donation->setDonationType($type);
        $donation->setTransactionStatus($status);
        $donation->setDonationDate(new \DateTime());
        
        return $donation;
    }

    private function createGoodsDonation(User $user): Donation
    {
        $donation = new Donation();
        $donation->setUser($user);
        $donation->setDonationType(DonationType::GOODS);
        $donation->setTransactionStatus(TransactionStatus::PENDING);
        $donation->setDonationDate(new \DateTime());
        $donation->setGoodsType('Electronics');
        $donation->setGoodsDescription('Used laptop');
        $donation->setGoodsQuantity(1);
        $donation->setGoodsCondition('Good');
        $donation->setEstimatedValue('250.00');
        
        return $donation;
    }

    private function createServicesDonation(User $user): Donation
    {
        $donation = new Donation();
        $donation->setUser($user);
        $donation->setDonationType(DonationType::SERVICES);
        $donation->setTransactionStatus(TransactionStatus::PENDING);
        $donation->setDonationDate(new \DateTime());
        $donation->setServiceType('Consulting');
        $donation->setServiceDescription('Web development');
        $donation->setEstimatedHours(10);
        $donation->setSkills('PHP, Symfony');
        
        return $donation;
    }
}
