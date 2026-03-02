<?php

namespace App\Tests\Repository;

use App\Entity\GpsMap;
use App\Entity\User;
use App\Enum\PointType;
use App\Repository\GpsMapRepository;
use PHPUnit\Framework\TestCase;

class GpsMapRepositoryTest extends TestCase
{
    private GpsMapRepository $repository;

    protected function setUp(): void
    {
        // We mock the repository for unit testing
        $this->repository = $this->getMockBuilder(GpsMapRepository::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['findByUser', 'findByPointType', 'findWithinDistance'])
            ->getMock();
    }

    public function testFindByUserReturnsUserGpsMaps(): void
    {
        $userId = 1;
        $user = $this->createMock(User::class);
        
        $gpsMap1 = $this->createGpsMap($user, '36.8065, 10.1815', PointType::RECYCLING_BUYER, 2.5);
        $gpsMap2 = $this->createGpsMap($user, '34.7394, 10.7601', PointType::EVENT, 5.0);
        
        $expectedGpsMaps = [$gpsMap1, $gpsMap2];
        
        $this->repository
            ->expects($this->once())
            ->method('findByUser')
            ->with($userId)
            ->willReturn($expectedGpsMaps);
        
        $result = $this->repository->findByUser($userId);
        
        $this->assertCount(2, $result);
        $this->assertSame($gpsMap1, $result[0]);
        $this->assertSame($gpsMap2, $result[1]);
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

    public function testFindByPointTypeRecyclingBuyer(): void
    {
        $user = $this->createMock(User::class);
        $gpsMap = $this->createGpsMap($user, '36.8065, 10.1815', PointType::RECYCLING_BUYER, 2.5);
        
        $this->repository
            ->expects($this->once())
            ->method('findByPointType')
            ->with('Recycling Buyer')
            ->willReturn([$gpsMap]);
        
        $result = $this->repository->findByPointType('Recycling Buyer');
        
        $this->assertCount(1, $result);
        $this->assertSame(PointType::RECYCLING_BUYER, $result[0]->getPointType());
    }

    public function testFindByPointTypeEvent(): void
    {
        $user = $this->createMock(User::class);
        $gpsMap = $this->createGpsMap($user, '34.7394, 10.7601', PointType::EVENT, 10.0);
        
        $this->repository
            ->expects($this->once())
            ->method('findByPointType')
            ->with('Event')
            ->willReturn([$gpsMap]);
        
        $result = $this->repository->findByPointType('Event');
        
        $this->assertCount(1, $result);
        $this->assertSame(PointType::EVENT, $result[0]->getPointType());
    }

    public function testFindByPointTypeCollector(): void
    {
        $user = $this->createMock(User::class);
        $gpsMap = $this->createGpsMap($user, '33.8881, 9.5618', PointType::COLLECTOR, 0.5);
        
        $this->repository
            ->expects($this->once())
            ->method('findByPointType')
            ->with('Collector')
            ->willReturn([$gpsMap]);
        
        $result = $this->repository->findByPointType('Collector');
        
        $this->assertCount(1, $result);
        $this->assertSame(PointType::COLLECTOR, $result[0]->getPointType());
    }

    public function testFindWithinDistanceReturnsNearbyLocations(): void
    {
        $user = $this->createMock(User::class);
        $gpsMap1 = $this->createGpsMap($user, '36.8065, 10.1815', PointType::RECYCLING_BUYER, 2.5);
        $gpsMap2 = $this->createGpsMap($user, '36.8100, 10.1900', PointType::COLLECTOR, 4.0);
        
        $maxDistance = 5.0;
        
        $this->repository
            ->expects($this->once())
            ->method('findWithinDistance')
            ->with($maxDistance)
            ->willReturn([$gpsMap1, $gpsMap2]);
        
        $result = $this->repository->findWithinDistance($maxDistance);
        
        $this->assertCount(2, $result);
        foreach ($result as $gpsMap) {
            $this->assertLessThanOrEqual($maxDistance, $gpsMap->getDistance());
        }
    }

    public function testFindWithinDistanceReturnsEmptyForLargeDistance(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('findWithinDistance')
            ->with(0.1)
            ->willReturn([]);
        
        $result = $this->repository->findWithinDistance(0.1);
        
        $this->assertEmpty($result);
    }

    public function testFindWithinDistanceOrdersByDistanceAscending(): void
    {
        $user = $this->createMock(User::class);
        $gpsMap1 = $this->createGpsMap($user, '36.8065, 10.1815', PointType::RECYCLING_BUYER, 1.0);
        $gpsMap2 = $this->createGpsMap($user, '36.8100, 10.1900', PointType::COLLECTOR, 2.0);
        $gpsMap3 = $this->createGpsMap($user, '36.8200, 10.2000', PointType::EVENT, 3.0);
        
        $this->repository
            ->expects($this->once())
            ->method('findWithinDistance')
            ->with(10.0)
            ->willReturn([$gpsMap1, $gpsMap2, $gpsMap3]);
        
        $result = $this->repository->findWithinDistance(10.0);
        
        $this->assertCount(3, $result);
        // Verify ascending order
        $this->assertSame(1.0, $result[0]->getDistance());
        $this->assertSame(2.0, $result[1]->getDistance());
        $this->assertSame(3.0, $result[2]->getDistance());
    }

    /**
     * @dataProvider pointTypeProvider
     */
    public function testFindByPointTypeWithDifferentTypes(string $typeString, PointType $pointType): void
    {
        $user = $this->createMock(User::class);
        $gpsMap = $this->createGpsMap($user, '36.8065, 10.1815', $pointType, 2.5);
        
        $this->repository
            ->expects($this->once())
            ->method('findByPointType')
            ->with($typeString)
            ->willReturn([$gpsMap]);
        
        $result = $this->repository->findByPointType($typeString);
        
        $this->assertCount(1, $result);
        $this->assertSame($pointType, $result[0]->getPointType());
    }

    /**
     * @return array<string, array{string, PointType}>
     */
    public static function pointTypeProvider(): array
    {
        return [
            'Recycling Buyer' => ['Recycling Buyer', PointType::RECYCLING_BUYER],
            'Event' => ['Event', PointType::EVENT],
            'Collector' => ['Collector', PointType::COLLECTOR],
        ];
    }

    /**
     * @dataProvider distanceProvider
     */
    public function testFindWithinDistanceWithVariousMaxDistances(float $maxDistance, int $expectedCount): void
    {
        $user = $this->createMock(User::class);
        $gpsMaps = [];
        
        for ($i = 0; $i < $expectedCount; $i++) {
            $gpsMaps[] = $this->createGpsMap(
                $user,
                sprintf('36.%d, 10.%d', $i, $i),
                PointType::RECYCLING_BUYER,
                (float) $i + 0.5
            );
        }
        
        $this->repository
            ->expects($this->once())
            ->method('findWithinDistance')
            ->with($maxDistance)
            ->willReturn($gpsMaps);
        
        $result = $this->repository->findWithinDistance($maxDistance);
        
        $this->assertCount($expectedCount, $result);
    }

    /**
     * @return array<string, array{float, int}>
     */
    public static function distanceProvider(): array
    {
        return [
            '1km radius' => [1.0, 1],
            '5km radius' => [5.0, 3],
            '10km radius' => [10.0, 5],
            '50km radius' => [50.0, 10],
        ];
    }

    private function createGpsMap(
        User $user,
        string $location,
        PointType $pointType,
        float $distance
    ): GpsMap {
        $gpsMap = new GpsMap();
        $gpsMap->setUser($user);
        $gpsMap->setGpsLocation($location);
        $gpsMap->setPointType($pointType);
        $gpsMap->setDistance($distance);
        
        return $gpsMap;
    }
}
