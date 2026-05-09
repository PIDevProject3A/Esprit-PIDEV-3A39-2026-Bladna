<?php

namespace App\Tests\Entity;

use App\Entity\User;
use App\Entity\ForumTopic;
use App\Entity\ForumResponse;
use App\Enum\ForumStatus;
use PHPUnit\Framework\TestCase;

class ForumResponseTest extends TestCase
{
    private ForumResponse $response;
    private User $author;
    private ForumTopic $topic;

    protected function setUp(): void
    {
        $this->response = new ForumResponse();
        
        $this->author = new User();
        $this->author->setEmail('responder@example.com');
        $this->author->setFirstName('Jane');
        $this->author->setLastName('Smith');
        
        $this->topic = new ForumTopic();
        $this->topic->setTitle('Original Question');
        $this->topic->setContent('A question needing an answer');
    }

    /**
     * Test creating a forum response
     */
    public function testCreateForumResponse(): void
    {
        $this->response->setContent('Here is my answer to your question');
        $this->response->setAuthor($this->author);
        $this->response->setTopic($this->topic);
        $this->response->setStatus(ForumStatus::PENDING);

        $this->assertEquals('Here is my answer to your question', $this->response->getContent());
        $this->assertSame($this->author, $this->response->getAuthor());
        $this->assertSame($this->topic, $this->response->getTopic());
        $this->assertEquals(ForumStatus::PENDING, $this->response->getStatus());
    }

    /**
     * Test response status transitions
     */
    public function testResponseStatusTransition(): void
    {
        // Start as pending
        $this->response->setStatus(ForumStatus::PENDING);
        $this->assertEquals(ForumStatus::PENDING, $this->response->getStatus());

        // Approve it
        $this->response->setStatus(ForumStatus::APPROVED);
        $this->assertEquals(ForumStatus::APPROVED, $this->response->getStatus());

        // Can change back to pending
        $this->response->setStatus(ForumStatus::PENDING);
        $this->assertEquals(ForumStatus::PENDING, $this->response->getStatus());
    }

    /**
     * Test response can be rejected
     */
    public function testResponseCanBeRejected(): void
    {
        $this->response->setStatus(ForumStatus::PENDING);
        $this->response->setStatus(ForumStatus::REJECTED);

        $this->assertEquals(ForumStatus::REJECTED, $this->response->getStatus());
    }

    /**
     * Test response created and updated timestamps
     */
    public function testResponseTimestamps(): void
    {
        $now = new \DateTime();
        $this->response->setCreatedAt($now);
        $this->response->setUpdatedAt($now);

        $this->assertInstanceOf(\DateTime::class, $this->response->getCreatedAt());
        $this->assertInstanceOf(\DateTime::class, $this->response->getUpdatedAt());
    }

    /**
     * Test response updated at changes independently
     */
    public function testResponseUpdatedAtCanChangeIndependently(): void
    {
        $createdTime = new \DateTime('2026-01-01');
        $updatedTime = new \DateTime('2026-03-02');
        
        $this->response->setCreatedAt($createdTime);
        $this->response->setUpdatedAt($updatedTime);

        $this->assertEquals($createdTime->format('Y-m-d'), $this->response->getCreatedAt()->format('Y-m-d'));
        $this->assertEquals($updatedTime->format('Y-m-d'), $this->response->getUpdatedAt()->format('Y-m-d'));
        $this->assertNotEquals(
            $this->response->getCreatedAt()->getTimestamp(),
            $this->response->getUpdatedAt()->getTimestamp()
        );
    }
}
