# PHPStan Errors Analysis and Fixes Report

**Date:** March 1, 2026  
**Project:** Bladna Web Application  
**PHPStan Level:** 5  
**Features Analyzed:** GPS Integration, Donation, Download PDF of Donation

---

## Summary

| Category | Count |
|----------|-------|
| PHPStan Errors Found | 4 |
| PHPStan Errors Fixed | 4 |
| Doctrine Mapping Errors Found | 1 |
| Doctrine Mapping Errors Fixed | 1 |
| Files Modified | 3 |

---

## Part 1: PHPStan Analysis

## Error #1: Unnecessary Nullsafe Property Access

### Location
- **File:** `src/Service/DonationPdfService.php`
- **Line:** 56
- **Error Code:** `nullsafe.neverNull`

### Error Message
```
Using nullsafe property access "?->value" on left side of ?? is unnecessary. Use -> instead.
```

### Root Cause Analysis
The code was using both nullsafe operator (`?->`) AND null coalescing operator (`??`) together, which is redundant. When you use `?->`, it already returns `null` if the left side is null, so the `??` becomes unnecessary in certain contexts. However, PHPStan was warning that the pattern is confusing.

### Original Code (Before Fix)
```php
/**
 * Get formatted filename for the PDF
 */
public function getFilename(Donation $donation): string
{
    $type = strtolower($donation->getDonationType()?->value ?? 'donation');
    $date = $donation->getDonationDate()?->format('Y-m-d') ?? date('Y-m-d');
    
    return sprintf('donation-%s-%s-%d.pdf', $type, $date, $donation->getId() ?? 0);
}
```

### Fixed Code (After Fix)
```php
/**
 * Get formatted filename for the PDF
 */
public function getFilename(Donation $donation): string
{
    $donationType = $donation->getDonationType();
    $type = $donationType !== null ? strtolower($donationType->value) : 'donation';
    $donationDate = $donation->getDonationDate();
    $date = $donationDate !== null ? $donationDate->format('Y-m-d') : date('Y-m-d');
    
    return sprintf('donation-%s-%s-%d.pdf', $type, $date, $donation->getId() ?? 0);
}
```

### Comparison Table

| Aspect | Before | After |
|--------|--------|-------|
| Lines of Code | 3 | 5 |
| Null Checking | Implicit (nullsafe + coalescing) | Explicit (ternary with null check) |
| Readability | Compact but confusing | Clear and explicit |
| PHPStan Compliance | ❌ Error | ✅ Passes |

### Why This Fix Works
1. **Explicit Variable Assignment:** By assigning `getDonationType()` to a variable first, we can perform a clear null check.
2. **Ternary Operator:** Using `!== null` with ternary makes the intent crystal clear.
3. **PHPStan Friendly:** The explicit approach allows PHPStan to properly analyze the code flow.

---

## Errors #2, #3, #4: Mock Object Type Recognition

### Location
- **File:** `tests/Service/DonationPdfServiceTest.php`
- **Lines:** 166, 187, 204
- **Error Code:** `method.notFound`

### Error Messages
```
Line 166: Call to an undefined method Twig\Environment::expects().
Line 187: Call to an undefined method Twig\Environment::expects().
Line 204: Call to an undefined method Twig\Environment::method().
```

### Root Cause Analysis
PHPStan could not recognize that `$this->twig` was a **mock object** created by PHPUnit's `createMock()`. The property was typed only as `Environment`, but mock objects have additional methods like `expects()` and `method()` that don't exist on the real class.

### Original Code (Before Fix)

**Imports Section:**
```php
<?php

namespace App\Tests\Service;

use App\Entity\Donation;
use App\Entity\User;
use App\Enum\DonationType;
use App\Enum\TransactionStatus;
use App\Service\DonationPdfService;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
```

**Class Property Declaration:**
```php
class DonationPdfServiceTest extends TestCase
{
    private DonationPdfService $service;
    private Environment $twig;

    protected function setUp(): void
    {
        $this->twig = $this->createMock(Environment::class);
        $this->service = new DonationPdfService($this->twig);
    }
```

### Fixed Code (After Fix)

**Imports Section:**
```php
<?php

namespace App\Tests\Service;

use App\Entity\Donation;
use App\Entity\User;
use App\Enum\DonationType;
use App\Enum\TransactionStatus;
use App\Service\DonationPdfService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
```

**Class Property Declaration:**
```php
class DonationPdfServiceTest extends TestCase
{
    private DonationPdfService $service;
    /** @var Environment&MockObject */
    private Environment $twig;

    protected function setUp(): void
    {
        $this->twig = $this->createMock(Environment::class);
        $this->service = new DonationPdfService($this->twig);
    }
```

### Comparison Table

| Aspect | Before | After |
|--------|--------|-------|
| MockObject Import | ❌ Missing | ✅ Added |
| Property Type Annotation | `private Environment $twig;` | `/** @var Environment&MockObject */` + `private Environment $twig;` |
| PHPStan Recognition | Cannot see mock methods | Recognizes intersection type |
| Error Count | 3 errors | 0 errors |

### Key Changes Explained

1. **Added Import:**
   ```php
   use PHPUnit\Framework\MockObject\MockObject;
   ```
   This imports the MockObject interface from PHPUnit.

2. **Added PHPDoc Intersection Type:**
   ```php
   /** @var Environment&MockObject */
   ```
   This tells PHPStan that `$twig` is BOTH an `Environment` AND a `MockObject` simultaneously. The `&` symbol creates an intersection type.

### Why This Fix Works
- **Intersection Types:** PHPStan understands that when you use `&` between types, the variable has ALL the methods from both types.
- **MockObject Methods:** The `MockObject` interface declares methods like `expects()`, `method()`, `willReturn()`, etc.
- **Type Safety:** PHPStan can now verify that mock method calls are valid.

---

## Full File Comparisons

### File 1: src/Service/DonationPdfService.php

#### Complete Method - Before
```php
/**
 * Get formatted filename for the PDF
 */
public function getFilename(Donation $donation): string
{
    $type = strtolower($donation->getDonationType()?->value ?? 'donation');
    $date = $donation->getDonationDate()?->format('Y-m-d') ?? date('Y-m-d');
    
    return sprintf('donation-%s-%s-%d.pdf', $type, $date, $donation->getId() ?? 0);
}
```

#### Complete Method - After
```php
/**
 * Get formatted filename for the PDF
 */
public function getFilename(Donation $donation): string
{
    $donationType = $donation->getDonationType();
    $type = $donationType !== null ? strtolower($donationType->value) : 'donation';
    $donationDate = $donation->getDonationDate();
    $date = $donationDate !== null ? $donationDate->format('Y-m-d') : date('Y-m-d');
    
    return sprintf('donation-%s-%s-%d.pdf', $type, $date, $donation->getId() ?? 0);
}
```

### File 2: tests/Service/DonationPdfServiceTest.php

#### Header Section - Before
```php
<?php

namespace App\Tests\Service;

use App\Entity\Donation;
use App\Entity\User;
use App\Enum\DonationType;
use App\Enum\TransactionStatus;
use App\Service\DonationPdfService;
use PHPUnit\Framework\TestCase;
use Twig\Environment;

class DonationPdfServiceTest extends TestCase
{
    private DonationPdfService $service;
    private Environment $twig;

    protected function setUp(): void
    {
        $this->twig = $this->createMock(Environment::class);
        $this->service = new DonationPdfService($this->twig);
    }
```

#### Header Section - After
```php
<?php

namespace App\Tests\Service;

use App\Entity\Donation;
use App\Entity\User;
use App\Enum\DonationType;
use App\Enum\TransactionStatus;
use App\Service\DonationPdfService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Twig\Environment;

class DonationPdfServiceTest extends TestCase
{
    private DonationPdfService $service;
    /** @var Environment&MockObject */
    private Environment $twig;

    protected function setUp(): void
    {
        $this->twig = $this->createMock(Environment::class);
        $this->service = new DonationPdfService($this->twig);
    }
```

---

## PHPStan Output Comparison

### Before Fixes
```
 ------ ----------------------------------------------------------------- 
  Line   src\Service\DonationPdfService.php
 ------ -----------------------------------------------------------------       
  :56    Using nullsafe property access "?->value" on left side of ?? is        
         unnecessary. Use -> instead.
         🪪  nullsafe.neverNull
 ------ -----------------------------------------------------------------       

 ------ ----------------------------------------------------------
  Line   tests\Service\DonationPdfServiceTest.php
 ------ ----------------------------------------------------------
  :166   Call to an undefined method Twig\Environment::expects().
         🪪  method.notFound
  :187   Call to an undefined method Twig\Environment::expects().
         🪪  method.notFound
  :204   Call to an undefined method Twig\Environment::method().
         🪪  method.notFound
 ------ ----------------------------------------------------------

                                                                                
 [ERROR] Found 4 errors                                                         
```

### After Fixes
```
 [OK] No errors                                                                 
```

---

## Test Results Summary

All 106 tests pass successfully after the fixes:

```
PHPUnit 11.5.55 by Sebastian Bergmann and contributors.

Time: 00:03.435, Memory: 32.00 MB

Donation (App\Tests\Entity\Donation)
 ✔ 26 tests passing

Donation Pdf Service (App\Tests\Service\DonationPdfService)
 ✔ 21 tests passing

Donation Repository (App\Tests\Repository\DonationRepository)
 ✔ 14 tests passing

Gps Map (App\Tests\Entity\GpsMap)
 ✔ 30 tests passing

Gps Map Repository (App\Tests\Repository\GpsMapRepository)
 ✔ 15 tests passing

OK - Tests: 106, Assertions: 247
```

---

## Best Practices Learned

### 1. Null Safety Pattern
**Instead of:**
```php
$value = $object->getMethod()?->property ?? 'default';
```

**Prefer:**
```php
$result = $object->getMethod();
$value = $result !== null ? $result->property : 'default';
```

### 2. Mock Object Typing in PHPUnit
**Always declare mock properties with intersection types:**
```php
/** @var SomeClass&MockObject */
private SomeClass $mock;
```

### 3. Import MockObject Interface
**Always import when using mocks:**
```php
use PHPUnit\Framework\MockObject\MockObject;
```

---

## Commands Reference

```powershell
# Run PHPStan analysis
php -d memory_limit=512M vendor/bin/phpstan analyse src/ tests/ --level=5

# Run specific tests
php bin/phpunit tests/Service/DonationPdfServiceTest.php --testdox

# Run all tests
php bin/phpunit tests/Entity/ tests/Repository/ tests/Service/ --testdox

# Validate Doctrine mappings
php bin/console doctrine:schema:validate --skip-sync
```

---

## Conclusion

All 4 PHPStan errors were successfully resolved by:
1. Using explicit null checks instead of combined nullsafe and null coalescing operators
2. Adding proper PHPDoc intersection types for mock objects in test files
3. Importing the `MockObject` interface from PHPUnit

The codebase now passes PHPStan level 5 analysis with zero errors, and all 106 unit tests pass successfully.

---

# Part 2: Doctrine Doctor / Doctrine Mapping Analysis

## About Doctrine Doctor

**Doctrine Doctor** (`ahmed-bhs/doctrine-doctor`) is a **runtime analysis tool** for Doctrine ORM integrated into the Symfony Web Profiler. Unlike PHPStan (static analysis), it analyzes queries and entities **during application execution**.

### Features (66 Analyzers)
- **Performance:** N+1 queries, missing indexes, slow queries, excessive hydration
- **Security:** DQL/SQL injection, sensitive data exposure
- **Code Quality:** Cascade issues, bidirectional inconsistencies, type mismatches
- **Configuration:** Charset/collation, timezone handling

### How to Use

1. Run your Symfony application in `dev` environment
2. Open any page and perform actions (create donation, view GPS maps, etc.)
3. Click the **Symfony Web Debug Toolbar** at the bottom
4. Navigate to the **"Doctrine Doctor"** panel 🩺
5. Review detected issues and suggestions

---

## Doctrine Schema Validation Errors

### Error Found

```
doctrine:schema:validate --skip-sync

Mapping
-------

 [FAIL] The entity-class App\Entity\ForumPost mapping is invalid:
 * The association App\Entity\ForumPost#topic refers to the inverse side field 
   App\Entity\ForumTopic#posts which does not exist.
```

### Root Cause Analysis

The `ForumPost` entity declared a bidirectional relationship with `ForumTopic`:

```php
// ForumPost.php
#[ORM\ManyToOne(inversedBy: 'posts')]
private ?ForumTopic $topic = null;
```

However, `ForumTopic` was missing the corresponding `$posts` collection property. It only had `$responses` for `ForumResponse`.

### Entity Relationships Before Fix

```
┌─────────────────┐         ┌─────────────────┐
│  ForumPost      │         │  ForumTopic     │
├─────────────────┤         ├─────────────────┤
│ topic ──────────┼──inversedBy: 'posts'──>│ ??? (MISSING!)  │
└─────────────────┘         │                 │
                            │ responses ◄─────┤
┌─────────────────┐         │                 │
│ ForumResponse   │         └─────────────────┘
├─────────────────┤
│ topic ──────────┼──inversedBy: 'responses'─┘
└─────────────────┘
```

### Entity Relationships After Fix

```
┌─────────────────┐         ┌─────────────────┐
│  ForumPost      │         │  ForumTopic     │
├─────────────────┤         ├─────────────────┤
│ topic ──────────┼──inversedBy: 'posts'───>│ posts ✓         │
└─────────────────┘         │                 │
                            │ responses ◄─────┤
┌─────────────────┐         │                 │
│ ForumResponse   │         └─────────────────┘
├─────────────────┤
│ topic ──────────┼──inversedBy: 'responses'─┘
└─────────────────┘
```

---

## Fix Applied: ForumTopic.php

### Original Code (Before Fix)

```php
<?php

namespace App\Entity;

// ... imports ...

class ForumTopic
{
    // ... other properties ...

    /**
     * @var Collection<int, ForumResponse>
     */
    #[ORM\OneToMany(targetEntity: ForumResponse::class, mappedBy: 'topic', orphanRemoval: true)]
    private Collection $responses;

    public function __construct()
    {
        $this->responses = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    // ... other methods ...

    /**
     * @return Collection<int, ForumResponse>
     */
    public function getResponses(): Collection
    {
        return $this->responses;
    }

    public function addResponse(ForumResponse $response): static
    {
        if (!$this->responses->contains($response)) {
            $this->responses->add($response);
            $response->setTopic($this);
        }

        return $this;
    }

    public function removeResponse(ForumResponse $response): static
    {
        if ($this->responses->removeElement($response)) {
            if ($response->getTopic() === $this) {
                $response->setTopic(null);
            }
        }

        return $this;
    }
}
```

### Fixed Code (After Fix)

```php
<?php

namespace App\Entity;

// ... imports ...

class ForumTopic
{
    // ... other properties ...

    /**
     * @var Collection<int, ForumResponse>
     */
    #[ORM\OneToMany(targetEntity: ForumResponse::class, mappedBy: 'topic', orphanRemoval: true)]
    private Collection $responses;

    /**
     * @var Collection<int, ForumPost>
     */
    #[ORM\OneToMany(targetEntity: ForumPost::class, mappedBy: 'topic', orphanRemoval: true)]
    private Collection $posts;

    public function __construct()
    {
        $this->responses = new ArrayCollection();
        $this->posts = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    // ... other methods ...

    /**
     * @return Collection<int, ForumResponse>
     */
    public function getResponses(): Collection
    {
        return $this->responses;
    }

    public function addResponse(ForumResponse $response): static
    {
        if (!$this->responses->contains($response)) {
            $this->responses->add($response);
            $response->setTopic($this);
        }

        return $this;
    }

    public function removeResponse(ForumResponse $response): static
    {
        if ($this->responses->removeElement($response)) {
            if ($response->getTopic() === $this) {
                $response->setTopic(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ForumPost>
     */
    public function getPosts(): Collection
    {
        return $this->posts;
    }

    public function addPost(ForumPost $post): static
    {
        if (!$this->posts->contains($post)) {
            $this->posts->add($post);
            $post->setTopic($this);
        }

        return $this;
    }

    public function removePost(ForumPost $post): static
    {
        if ($this->posts->removeElement($post)) {
            if ($post->getTopic() === $this) {
                $post->setTopic(null);
            }
        }

        return $this;
    }
}
```

### Comparison Table

| Aspect | Before | After |
|--------|--------|-------|
| `$posts` property | ❌ Missing | ✅ Added |
| `$posts` initialization | ❌ Not initialized | ✅ `new ArrayCollection()` |
| `getPosts()` method | ❌ Missing | ✅ Added |
| `addPost()` method | ❌ Missing | ✅ Added |
| `removePost()` method | ❌ Missing | ✅ Added |
| Doctrine Validation | ❌ FAIL | ✅ OK |

---

## Validation After Fix

```powershell
PS C:\Dev\Web> php bin/console doctrine:schema:validate --skip-sync

Mapping
-------

 [OK] The mapping files are correct.

Database
--------

 [SKIPPED] The database was not checked for synchronicity.
```

---

## Entity Analysis: Your Features

### Donation Entity Analysis

```
Entity: App\Entity\Donation
Table: donations
Repository: App\Repository\DonationRepository

Fields:
├── id (integer, PK, auto-generated)
├── amount (decimal, precision 10, scale 2, nullable)
├── donationType (enum: DonationType)
├── donationDate (datetime)
├── transactionStatus (enum: TransactionStatus)
├── goodsType (string, nullable)
├── goodsDescription (text, nullable)
├── goodsQuantity (integer, nullable)
├── goodsCondition (string, nullable)
├── estimatedValue (decimal, nullable)
├── serviceType (string, nullable)
├── serviceDescription (text, nullable)
├── estimatedHours (integer, nullable)
├── skills (string, nullable)
└── availabilityDate (date, nullable)

Associations:
└── user (ManyToOne -> User, inversedBy: 'donations', not nullable)

Status: ✅ Valid Mapping
```

### GpsMap Entity Analysis

```
Entity: App\Entity\GpsMap
Table: gps_map
Repository: App\Repository\GpsMapRepository

Fields:
├── id (integer, PK, auto-generated)
├── gpsLocation (string, length 255, not nullable)
├── pointType (enum: PointType)
└── distance (float, nullable)

Associations:
└── user (ManyToOne -> User, inversedBy: 'gpsMaps', not nullable)

Status: ✅ Valid Mapping

⚠️ Potential Issue (Doctrine Doctor would flag this):
   - Field 'distance' uses FLOAT type
   - Recommendation: Consider using DECIMAL for precise calculations
```

---

## Doctrine Doctor Runtime Checks

When you run the application and access the profiler, Doctrine Doctor will analyze:

### For Your Features

| Feature | Runtime Checks |
|---------|----------------|
| **GPS Integration** | N+1 queries when loading user GPS maps, missing indexes on `gps_location` |
| **Donation** | N+1 queries for user donations, lazy loading of User relation |
| **PDF Download** | Single entity fetch efficiency, no collection issues |

### How to View Results

1. Start your Symfony dev server:
   ```powershell
   symfony server:start
   ```

2. Navigate to donation list or GPS map pages

3. Click the Web Debug Toolbar → Doctrine Doctor panel

4. Review suggestions like:
   - "Use `->addSelect('u')` to eager load users"
   - "Add index on `donations.user_id` for faster queries"

---

## Complete Commands Reference

```powershell
# PHPStan Analysis
php -d memory_limit=512M vendor/bin/phpstan analyse src/ tests/ --level=5

# Doctrine Mapping Validation
php bin/console doctrine:schema:validate --skip-sync

# Full Database Sync Check
php bin/console doctrine:schema:validate

# List All Entities
php bin/console doctrine:mapping:info

# Describe Specific Entity
php bin/console doctrine:mapping:describe App\Entity\Donation
php bin/console doctrine:mapping:describe App\Entity\GpsMap

# Run PHPUnit Tests
php bin/phpunit tests/Entity/ tests/Repository/ tests/Service/ --testdox
```

---

## Final Summary

### All Errors Fixed

| Tool | Errors Found | Errors Fixed | Status |
|------|-------------|--------------|--------|
| PHPStan Level 5 | 4 | 4 | ✅ Pass |
| Doctrine Mapping | 1 | 1 | ✅ Pass |
| PHPUnit Tests | 0 | 0 | ✅ 106 tests pass |

### Files Modified

1. `src/Service/DonationPdfService.php` - Fixed nullsafe operator usage
2. `tests/Service/DonationPdfServiceTest.php` - Fixed mock object typing
3. `src/Entity/ForumTopic.php` - Added missing `$posts` collection

### Your Features Status

| Feature | PHPStan | Doctrine | Tests | Status |
|---------|---------|----------|-------|--------|
| GPS Integration | ✅ | ✅ | 45 tests | Ready |
| Donation | ✅ | ✅ | 40 tests | Ready |
| PDF Download | ✅ | ✅ | 21 tests | Ready |
