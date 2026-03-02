<?php

namespace App\Tests\Entity;

use App\Entity\GpsMap;
use App\Entity\User;
use App\Enum\PointType;
use PHPUnit\Framework\TestCase;

class GpsMapTest extends TestCase
{
    private GpsMap $gpsMap;

    protected function setUp(): void
    {
        $this->gpsMap = new GpsMap();
    }

    public function testGetIdReturnsNullByDefault(): void
    {
        $this->assertNull($this->gpsMap->getId());
    }

    public function testSetAndGetUser(): void
    {
        $user = $this->createMock(User::class);
        
        $result = $this->gpsMap->setUser($user);
        
        $this->assertSame($this->gpsMap, $result);
        $this->assertSame($user, $this->gpsMap->getUser());
    }

    public function testSetUserToNull(): void
    {
        $this->gpsMap->setUser(null);
        
        $this->assertNull($this->gpsMap->getUser());
    }

    public function testSetAndGetGpsLocation(): void
    {
        $location = '36.8065, 10.1815';
        
        $result = $this->gpsMap->setGpsLocation($location);
        
        $this->assertSame($this->gpsMap, $result);
        $this->assertSame($location, $this->gpsMap->getGpsLocation());
    }

    public function testGetGpsLocationReturnsNullByDefault(): void
    {
        $this->assertNull($this->gpsMap->getGpsLocation());
    }

    public function testSetAndGetPointTypeRecyclingBuyer(): void
    {
        $result = $this->gpsMap->setPointType(PointType::RECYCLING_BUYER);
        
        $this->assertSame($this->gpsMap, $result);
        $this->assertSame(PointType::RECYCLING_BUYER, $this->gpsMap->getPointType());
    }

    public function testSetAndGetPointTypeEvent(): void
    {
        $this->gpsMap->setPointType(PointType::EVENT);
        
        $this->assertSame(PointType::EVENT, $this->gpsMap->getPointType());
    }

    public function testSetAndGetPointTypeCollector(): void
    {
        $this->gpsMap->setPointType(PointType::COLLECTOR);
        
        $this->assertSame(PointType::COLLECTOR, $this->gpsMap->getPointType());
    }

    public function testSetAndGetDistance(): void
    {
        $result = $this->gpsMap->setDistance(5.5);
        
        $this->assertSame($this->gpsMap, $result);
        $this->assertSame(5.5, $this->gpsMap->getDistance());
    }

    public function testSetDistanceToNull(): void
    {
        $this->gpsMap->setDistance(null);
        
        $this->assertNull($this->gpsMap->getDistance());
    }

    public function testGetDistanceReturnsNullByDefault(): void
    {
        $this->assertNull($this->gpsMap->getDistance());
    }

    public function testSetDistanceWithZero(): void
    {
        $this->gpsMap->setDistance(0.0);
        
        $this->assertSame(0.0, $this->gpsMap->getDistance());
    }

    public function testSetDistanceWithLargeValue(): void
    {
        $this->gpsMap->setDistance(999.99);
        
        $this->assertSame(999.99, $this->gpsMap->getDistance());
    }

    // Integration tests
    public function testCompleteGpsMapCreation(): void
    {
        $user = $this->createMock(User::class);
        
        $this->gpsMap
            ->setUser($user)
            ->setGpsLocation('36.8065, 10.1815')
            ->setPointType(PointType::RECYCLING_BUYER)
            ->setDistance(2.5);

        $this->assertSame($user, $this->gpsMap->getUser());
        $this->assertSame('36.8065, 10.1815', $this->gpsMap->getGpsLocation());
        $this->assertSame(PointType::RECYCLING_BUYER, $this->gpsMap->getPointType());
        $this->assertSame(2.5, $this->gpsMap->getDistance());
    }

    public function testGpsMapEventLocation(): void
    {
        $user = $this->createMock(User::class);
        
        $this->gpsMap
            ->setUser($user)
            ->setGpsLocation('34.7394, 10.7601')
            ->setPointType(PointType::EVENT)
            ->setDistance(10.0);

        $this->assertSame(PointType::EVENT, $this->gpsMap->getPointType());
        $this->assertSame('34.7394, 10.7601', $this->gpsMap->getGpsLocation());
    }

    public function testGpsMapCollectorPoint(): void
    {
        $user = $this->createMock(User::class);
        
        $this->gpsMap
            ->setUser($user)
            ->setGpsLocation('33.8881, 9.5618')
            ->setPointType(PointType::COLLECTOR)
            ->setDistance(0.5);

        $this->assertSame(PointType::COLLECTOR, $this->gpsMap->getPointType());
        $this->assertSame(0.5, $this->gpsMap->getDistance());
    }

    /**
     * @dataProvider gpsLocationProvider
     */
    public function testValidGpsLocationFormats(string $location): void
    {
        $this->gpsMap->setGpsLocation($location);
        
        $this->assertSame($location, $this->gpsMap->getGpsLocation());
    }

    /**
     * @return array<string, array<string>>
     */
    public static function gpsLocationProvider(): array
    {
        return [
            'Tunis' => ['36.8065, 10.1815'],
            'Sfax' => ['34.7394, 10.7601'],
            'Sousse' => ['35.8254, 10.6084'],
            'Gabès' => ['33.8881, 9.5618'],
            'Negative coordinates' => ['-33.8688, 151.2093'],
            'Zero coordinates' => ['0.0, 0.0'],
        ];
    }

    /**
     * @dataProvider pointTypeProvider
     */
    public function testAllPointTypes(PointType $pointType, string $expectedValue): void
    {
        $this->gpsMap->setPointType($pointType);
        
        $this->assertSame($pointType, $this->gpsMap->getPointType());
        $this->assertSame($expectedValue, $pointType->value);
    }

    /**
     * @return array<string, array{PointType, string}>
     */
    public static function pointTypeProvider(): array
    {
        return [
            'Recycling Buyer' => [PointType::RECYCLING_BUYER, 'Recycling Buyer'],
            'Event' => [PointType::EVENT, 'Event'],
            'Collector' => [PointType::COLLECTOR, 'Collector'],
        ];
    }

    /**
     * @dataProvider distanceProvider
     */
    public function testDistanceValues(?float $distance): void
    {
        $this->gpsMap->setDistance($distance);
        
        $this->assertSame($distance, $this->gpsMap->getDistance());
    }

    /**
     * @return array<string, array<?float>>
     */
    public static function distanceProvider(): array
    {
        return [
            'null' => [null],
            'zero' => [0.0],
            'small' => [0.1],
            'medium' => [50.5],
            'large' => [500.0],
        ];
    }
}
