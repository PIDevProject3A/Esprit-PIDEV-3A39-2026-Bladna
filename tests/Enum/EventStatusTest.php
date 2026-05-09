<?php

namespace App\Tests\Enum;

use App\Enum\EventStatus;
use PHPUnit\Framework\TestCase;

class EventStatusTest extends TestCase
{
    /**
     * Test that EventStatus enum has PLANNED value
     */
    public function testEventStatusHasPlannedValue(): void
    {
        $this->assertEquals(EventStatus::PLANNED, EventStatus::PLANNED);
    }

    /**
     * Test that EventStatus enum has COMPLETED value
     */
    public function testEventStatusHasCompletedValue(): void
    {
        $this->assertEquals(EventStatus::COMPLETED, EventStatus::COMPLETED);
    }

    /**
     * Test EventStatus can be created from Planned string
     */
    public function testEventStatusCanBeCreatedFromPlannedString(): void
    {
        $status = EventStatus::from('Planned');
        $this->assertEquals(EventStatus::PLANNED, $status);
    }

    /**
     * Test EventStatus can be created from Completed string
     */
    public function testEventStatusCanBeCreatedFromCompletedString(): void
    {
        $status = EventStatus::from('Completed');
        $this->assertEquals(EventStatus::COMPLETED, $status);
    }

    /**
     * Test EventStatus value returns correct string for planned
     */
    public function testEventStatusValueIsPlanned(): void
    {
        $this->assertEquals('Planned', EventStatus::PLANNED->value);
    }

    /**
     * Test EventStatus value returns correct string for completed
     */
    public function testEventStatusValueIsCompleted(): void
    {
        $this->assertEquals('Completed', EventStatus::COMPLETED->value);
    }

    /**
     * Test all EventStatus values are defined
     */
    public function testAllEventStatusesAreDefined(): void
    {
        $allStatuses = EventStatus::cases();
        $this->assertCount(2, $allStatuses);
        $this->assertContains(EventStatus::PLANNED, $allStatuses);
        $this->assertContains(EventStatus::COMPLETED, $allStatuses);
    }
}
