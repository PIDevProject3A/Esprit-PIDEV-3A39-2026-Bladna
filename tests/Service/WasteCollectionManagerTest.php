<?php

namespace App\Tests\Service;

use App\Entity\WasteCollection;
use App\Enum\WasteType;
use App\Service\WasteCollectionManager;
use PHPUnit\Framework\TestCase;

class WasteCollectionManagerTest extends TestCase
{
    private WasteCollectionManager $manager;

    protected function setUp(): void
    {
        $this->manager = new WasteCollectionManager();
    }

    private function createValidCollection(): WasteCollection
    {
        $wc = new WasteCollection();
        $wc->setLocation('Parc central')
            ->setWasteType(WasteType::PLASTIC)
            ->setQuantity(2.5)
            ->setCollectionDate(new \DateTime());
        return $wc;
    }

    public function testValidCollection(): void
    {
        $wc = $this->createValidCollection();
        $this->assertTrue($this->manager->validate($wc));
    }

    public function testCollectionWithoutLocation(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $wc = $this->createValidCollection();
        $wc->setLocation('');
        $this->manager->validate($wc);
    }

    public function testCollectionWithoutWasteType(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $wc = $this->createValidCollection();
        $wc->setWasteType(null);
        $this->manager->validate($wc);
    }

    public function testCollectionWithNegativeQuantity(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $wc = $this->createValidCollection();
        $wc->setQuantity(-1);
        $this->manager->validate($wc);
    }

    public function testCollectionWithoutDate(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $wc = $this->createValidCollection();
        // bypass type hint and clear property by reflection
        $ref = new \ReflectionProperty(WasteCollection::class, 'collectionDate');
        $ref->setAccessible(true);
        $ref->setValue($wc, null);
        $this->manager->validate($wc);
    }
}
