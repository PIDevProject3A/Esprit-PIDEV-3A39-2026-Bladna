<?php

namespace App\Tests\Enum;

use App\Enum\ForumStatus;
use PHPUnit\Framework\TestCase;

class ForumStatusTest extends TestCase
{
    /**
     * Test that ForumStatus enum has required values
     */
    public function testForumStatusHasPendingValue(): void
    {
        $this->assertEquals(ForumStatus::PENDING, ForumStatus::PENDING);
    }

    /**
     * Test that ForumStatus enum has approved value
     */
    public function testForumStatusHasApprovedValue(): void
    {
        $this->assertEquals(ForumStatus::APPROVED, ForumStatus::APPROVED);
    }

    /**
     * Test that ForumStatus enum has rejected value
     */
    public function testForumStatusHasRejectedValue(): void
    {
        $this->assertEquals(ForumStatus::REJECTED, ForumStatus::REJECTED);
    }

    /**
     * Test ForumStatus can be created from string
     */
    public function testForumStatusCanBeCreatedFromPendingString(): void
    {
        $status = ForumStatus::from('pending');
        $this->assertEquals(ForumStatus::PENDING, $status);
    }

    /**
     * Test ForumStatus can be created from approved string
     */
    public function testForumStatusCanBeCreatedFromApprovedString(): void
    {
        $status = ForumStatus::from('approved');
        $this->assertEquals(ForumStatus::APPROVED, $status);
    }

    /**
     * Test ForumStatus can be created from rejected string
     */
    public function testForumStatusCanBeCreatedFromRejectedString(): void
    {
        $status = ForumStatus::from('rejected');
        $this->assertEquals(ForumStatus::REJECTED, $status);
    }

    /**
     * Test ForumStatus value method returns correct string
     */
    public function testForumStatusValueIsPending(): void
    {
        $this->assertEquals('pending', ForumStatus::PENDING->value);
    }

    /**
     * Test ForumStatus value method returns approved
     */
    public function testForumStatusValueIsApproved(): void
    {
        $this->assertEquals('approved', ForumStatus::APPROVED->value);
    }

    /**
     * Test ForumStatus value method returns rejected
     */
    public function testForumStatusValueIsRejected(): void
    {
        $this->assertEquals('rejected', ForumStatus::REJECTED->value);
    }

    /**
     * Test three valid statuses exist
     */
    public function testAllForumStatusesAreDefined(): void
    {
        $allStatuses = ForumStatus::cases();
        $this->assertCount(3, $allStatuses);
        $this->assertContains(ForumStatus::PENDING, $allStatuses);
        $this->assertContains(ForumStatus::APPROVED, $allStatuses);
        $this->assertContains(ForumStatus::REJECTED, $allStatuses);
    }
}
