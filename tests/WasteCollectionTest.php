<?php

namespace App\Tests;

use App\Entity\WasteCollection;
use App\Enum\WasteType;
use App\Enum\CollectionStatus;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class WasteCollectionTest extends TestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        // build a validator that reads the attributes placed on the entity
        $this->validator = Validation::createValidatorBuilder()
            ->enableAnnotationMapping()
            ->getValidator();
    }

    private function createValidWasteCollection(): WasteCollection
    {
        $wc = new WasteCollection();
        $wc->setLocation('Centre-ville')
            ->setWasteType(WasteType::ORGANIC)
            ->setQuantity(5.0)
            ->setCollectionDate(new \DateTime('+1 day'));

        // the constructor already initializes status, createdAt, unit, ...
        return $wc;
    }

    public function testValidWasteCollection(): void
    {
        $wc = $this->createValidWasteCollection();
        $violations = $this->validator->validate($wc);

        $this->assertCount(0, $violations, (string)$violations);
    }

    public function testLocationIsBlank(): void
    {
        $wc = $this->createValidWasteCollection();
        $wc->setLocation('');
        $violations = $this->validator->validate($wc);

        $this->assertNotEmpty($violations);
        $this->assertStringContainsString('La localisation est obligatoire', (string)$violations);
    }

    public function testQuantityMustBePositive(): void
    {
        $wc = $this->createValidWasteCollection();
        $wc->setQuantity(0);
        $violations = $this->validator->validate($wc);

        $this->assertNotEmpty($violations);
        $this->assertStringContainsString('La quantité doit être positive', (string)$violations);
    }

    public function testCollectionDateCannotBeNull(): void
    {
        $wc = $this->createValidWasteCollection();
        // setter does not accept null, use reflection to bypass
        $ref = new \ReflectionProperty(WasteCollection::class, 'collectionDate');
        $ref->setAccessible(true);
        $ref->setValue($wc, null);

        $violations = $this->validator->validate($wc);

        $this->assertNotEmpty($violations);
        $this->assertStringContainsString('La date de collecte est obligatoire', (string)$violations);
    }

    public function testToStringUsesId(): void
    {
        $wc = $this->createValidWasteCollection();
        // default id is null, should fallback to 0
        $this->assertSame('Collecte #0', (string) $wc);

        // set id via reflection to simulate persisted entity
        $ref = new \ReflectionProperty(WasteCollection::class, 'id');
        $ref->setAccessible(true);
        $ref->setValue($wc, 123);
        $this->assertSame('Collecte #123', (string) $wc);
    }
}
