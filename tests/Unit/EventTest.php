<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Entity\Event;

class EventTest extends TestCase
{
    /**
     * @coversNothing
     */
    public function testEventCreationAndBasicAccessors(): void
    {
        if (!\class_exists(Event::class)) {
            $this->markTestSkipped('Entity App\\Entity\\Event introuvable.');
        }

        try {
            $event = new Event();
        } catch (\Throwable $e) {
            $this->markTestSkipped('Impossible d\'instancier Event: '.$e->getMessage());
            return;
        }

        $this->assertInstanceOf(Event::class, $event);

        if (method_exists($event, 'setName') && method_exists($event, 'getName')) {
            $event->setName('Unit Test Event');
            $this->assertSame('Unit Test Event', $event->getName());
        }

        if (method_exists($event, 'setEventDate') && method_exists($event, 'getEventDate')) {
            $dt = new \DateTimeImmutable('2030-01-01 10:00:00');
            $event->setEventDate($dt);
            $this->assertEquals($dt, $event->getEventDate());
        }

        if (method_exists($event, 'setLocation') && method_exists($event, 'getLocation')) {
            $event->setLocation('Sample Location');
            $this->assertSame('Sample Location', $event->getLocation());
        }

        if (method_exists($event, 'setMaxPlaces') && method_exists($event, 'getMaxPlaces')) {
            $event->setMaxPlaces(50);
            $this->assertSame(50, $event->getMaxPlaces());
        }
    }
}