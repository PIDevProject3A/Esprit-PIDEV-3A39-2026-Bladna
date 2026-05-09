<?php

namespace App\Tests\Entity;

use App\Entity\Event;
use App\Entity\User;
use App\Enum\EventStatus;
use PHPUnit\Framework\TestCase;

class EventTest extends TestCase
{
    private Event $event;
    private User $organizer;

    protected function setUp(): void
    {
        $this->event = new Event();
        
        $this->organizer = new User();
        $this->organizer->setEmail('event.organizer@example.com');
        $this->organizer->setFirstName('John');
        $this->organizer->setLastName('Smith');
    }

    /**
     * Test creating an event with all required properties
     */
    public function testCreateEvent(): void
    {
        $eventDate = new \DateTime('2026-05-15 10:00:00');
        
        $this->event->setName('Community Clean Up Day');
        $this->event->setDescription('A day to clean up the local park');
        $this->event->setEventDate($eventDate);
        $this->event->setLocation('Central Park, Downtown');
        $this->event->setOrganizer($this->organizer);
        $this->event->setBudget('500.00');
        $this->event->setStatus(EventStatus::PLANNED);
        $this->event->setMaxPlaces(50);

        $this->assertEquals('Community Clean Up Day', $this->event->getName());
        $this->assertEquals('A day to clean up the local park', $this->event->getDescription());
        $this->assertSame($eventDate, $this->event->getEventDate());
        $this->assertEquals('Central Park, Downtown', $this->event->getLocation());
        $this->assertSame($this->organizer, $this->event->getOrganizer());
        $this->assertEquals('500.00', $this->event->getBudget());
        $this->assertEquals(EventStatus::PLANNED, $this->event->getStatus());
        $this->assertEquals(50, $this->event->getMaxPlaces());
    }

    /**
     * Test event status transitions
     */
    public function testEventStatusTransition(): void
    {
        $this->event->setStatus(EventStatus::PLANNED);
        $this->assertEquals(EventStatus::PLANNED, $this->event->getStatus());

        $this->event->setStatus(EventStatus::COMPLETED);
        $this->assertEquals(EventStatus::COMPLETED, $this->event->getStatus());
    }

    /**
     * Test event description can be optional
     */
    public function testEventDescriptionIsOptional(): void
    {
        $this->event->setName('Quick Event');
        $this->event->setDescription(null);

        $this->assertNull($this->event->getDescription());
    }

    /**
     * Test event with limited places
     */
    public function testEventWithMaxPlaces(): void
    {
        $this->event->setName('Exclusive Event');
        $this->event->setMaxPlaces(25);

        $this->assertEquals(25, $this->event->getMaxPlaces());
    }

    /**
     * Test event with unlimited places (null)
     */
    public function testEventWithUnlimitedPlaces(): void
    {
        $this->event->setName('Open Event');
        $this->event->setMaxPlaces(null);

        $this->assertNull($this->event->getMaxPlaces());
    }

    /**
     * Test event budget handling
     */
    public function testEventBudgetHandling(): void
    {
        $this->event->setBudget('1250.50');

        $this->assertEquals('1250.50', $this->event->getBudget());
    }

    /**
     * Test event photos storage
     */
    public function testEventPhotos(): void
    {
        $photos = json_encode(['photo1.jpg', 'photo2.jpg', 'photo3.jpg']);
        $this->event->setPhotos($photos);

        $this->assertEquals($photos, $this->event->getPhotos());
    }

    /**
     * Test event location validation format
     */
    public function testEventLocation(): void
    {
        $this->event->setLocation('123 Main Street, City - State');

        $this->assertEquals('123 Main Street, City - State', $this->event->getLocation());
    }

    /**
     * Test event can have an organizer
     */
    public function testEventWithOrganizer(): void
    {
        $this->event->setOrganizer($this->organizer);

        $this->assertSame($this->organizer, $this->event->getOrganizer());
    }

    /**
     * Test event can have no organizer (nullable)
     */
    public function testEventWithoutOrganizer(): void
    {
        $this->event->setOrganizer(null);

        $this->assertNull($this->event->getOrganizer());
    }
}
