<?php

namespace App\Tests\Entity;

use App\Entity\User;
use App\Entity\ForumTopic;
use App\Entity\ForumCategory;
use App\Entity\ForumResponse;
use App\Enum\ForumStatus;
use PHPUnit\Framework\TestCase;

class ForumTopicTest extends TestCase
{
    private ForumTopic $topic;
    private User $author;
    private ForumCategory $category;

    protected function setUp(): void
    {
        $this->topic = new ForumTopic();
        
        $this->author = new User();
        $this->author->setEmail('author@example.com');
        $this->author->setFirstName('John');
        $this->author->setLastName('Doe');
        
        $this->category = new ForumCategory();
        $this->category->setName('General Discussion');
        $this->category->setDescription('General topics');
    }

    /**
     * Test creating a forum topic with basic properties
     */
    public function testCreateForumTopic(): void
    {
        $this->topic->setTitle('How to recycle plastic?');
        $this->topic->setContent('I have a question about plastic recycling');
        $this->topic->setAuthor($this->author);
        $this->topic->setCategory($this->category);
        $this->topic->setStatus(ForumStatus::PENDING);

        $this->assertEquals('How to recycle plastic?', $this->topic->getTitle());
        $this->assertEquals('I have a question about plastic recycling', $this->topic->getContent());
        $this->assertSame($this->author, $this->topic->getAuthor());
        $this->assertSame($this->category, $this->topic->getCategory());
        $this->assertEquals(ForumStatus::PENDING, $this->topic->getStatus());
    }

    /**
     * Test topic status can transition from PENDING to APPROVED
     */
    public function testTopicStatusTransitionPendingToApproved(): void
    {
        $this->topic->setStatus(ForumStatus::PENDING);
        $this->assertEquals(ForumStatus::PENDING, $this->topic->getStatus());

        $this->topic->setStatus(ForumStatus::APPROVED);
        $this->assertEquals(ForumStatus::APPROVED, $this->topic->getStatus());
    }

    /**
     * Test topic status can transition from PENDING to REJECTED
     */
    public function testTopicStatusTransitionPendingToRejected(): void
    {
        $this->topic->setStatus(ForumStatus::PENDING);
        $this->topic->setStatus(ForumStatus::REJECTED);
        
        $this->assertEquals(ForumStatus::REJECTED, $this->topic->getStatus());
    }

    /**
     * Test topic can store and retrieve created timestamp
     */
    public function testTopicCreatedAtTimestamp(): void
    {
        $now = new \DateTime();
        $this->topic->setCreatedAt($now);

        $this->assertInstanceOf(\DateTime::class, $this->topic->getCreatedAt());
        $this->assertEquals($now->getTimestamp(), $this->topic->getCreatedAt()->getTimestamp());
    }

    /**
     * Test topic with responses collection
     */
    public function testTopicCanHaveResponses(): void
    {
        $this->topic->setTitle('Question');
        $this->topic->setContent('A sample question');
        
        $response1 = new ForumResponse();
        $response1->setContent('First answer');
        $response1->setTopic($this->topic);
        
        $response2 = new ForumResponse();
        $response2->setContent('Second answer');
        $response2->setTopic($this->topic);

        $this->topic->addResponse($response1);
        $this->topic->addResponse($response2);

        $this->assertCount(2, $this->topic->getResponses());
    }
}
