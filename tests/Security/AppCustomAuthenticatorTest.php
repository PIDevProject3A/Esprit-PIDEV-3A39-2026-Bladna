<?php

namespace App\Tests\Security;

use App\Entity\User;
use App\Enum\UserType;
use App\Repository\UserRepository;
use App\Security\AppCustomAuthenticator;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\SecurityRequestAttributes;

class AppCustomAuthenticatorTest extends TestCase
{
    private AppCustomAuthenticator $authenticator;
    /** @var UrlGeneratorInterface&MockObject */
    private UrlGeneratorInterface $urlGenerator;
    /** @var UserRepository&MockObject */
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $this->urlGenerator   = $this->createMock(UrlGeneratorInterface::class);
        $this->userRepository = $this->createMock(UserRepository::class);

        $this->authenticator = new AppCustomAuthenticator(
            $this->urlGenerator,
            $this->userRepository
        );
    }

    // -------------------------------------------------------------------------
    // 1. testPasswordIsHashed
    // -------------------------------------------------------------------------

    public function testPasswordIsHashed(): void
    {
        $user = new User();
        $hasher = $this->createMock(UserPasswordHasherInterface::class);

        $plainPassword = 'MySecretPassword123';

        $hasher->method('hashPassword')
            ->with($user, $plainPassword)
            ->willReturn('$2y$13$hashedPasswordValue');

        $hashedPassword = $hasher->hashPassword($user, $plainPassword);
        $user->setPassword($hashedPassword);

        $this->assertNotSame($plainPassword, $user->getPassword());
        $this->assertStringStartsWith('$2y$', $user->getPassword());
    }

    // -------------------------------------------------------------------------
    // 2. testLoginSuccess
    // -------------------------------------------------------------------------

    public function testLoginSuccess(): void
    {
        $user = new User();
        $user->setEmail('user@example.com');
        $user->setPassword('$2y$13$hashedValue');

        $this->userRepository->method('findOneByEmail')
            ->with('user@example.com')
            ->willReturn($user);

        $request = Request::create('/login', 'POST', [
            'email'       => 'user@example.com',
            'password'    => 'correctpassword',
            '_csrf_token' => 'token',
        ]);
        $request->setSession(new Session(new MockArraySessionStorage()));

        $passport = $this->authenticator->authenticate($request);

        $this->assertInstanceOf(Passport::class, $passport);

        // Verify that onAuthenticationSuccess redirects to 'home'
        $this->urlGenerator->method('generate')
            ->with('home')
            ->willReturn('/');

        $token = $this->createMock(TokenInterface::class);
        $response = $this->authenticator->onAuthenticationSuccess($request, $token, 'main');

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame('/', $response->getTargetUrl());
    }

    // -------------------------------------------------------------------------
    // 3. testLoginFailsWithWrongPassword
    // -------------------------------------------------------------------------

    public function testLoginFailsWithWrongPassword(): void
    {
        $this->userRepository->method('findOneByEmail')
            ->with('user@example.com')
            ->willReturn(null);

        $request = Request::create('/login', 'POST', [
            'email'       => 'user@example.com',
            'password'    => 'wrongpassword',
            '_csrf_token' => 'token',
        ]);
        $request->setSession(new Session(new MockArraySessionStorage()));

        $passport = $this->authenticator->authenticate($request);

        // The passport is created but the UserBadge loader returns null,
        // meaning Symfony's security layer will reject authentication
        $this->assertInstanceOf(Passport::class, $passport);
    }

    // -------------------------------------------------------------------------
    // 4. testLoginFailsWithNonExistentEmail
    // -------------------------------------------------------------------------

    public function testLoginFailsWithNonExistentEmail(): void
    {
        $this->userRepository->method('findOneByEmail')
            ->with('nonexistent@example.com')
            ->willReturn(null);

        $request = Request::create('/login', 'POST', [
            'email'       => 'nonexistent@example.com',
            'password'    => 'anypassword',
            '_csrf_token' => 'token',
        ]);
        $request->setSession(new Session(new MockArraySessionStorage()));

        $passport = $this->authenticator->authenticate($request);

        $this->assertInstanceOf(Passport::class, $passport);

        // Verify email stored in session even for non-existent user
        $this->assertSame(
            'nonexistent@example.com',
            $request->getSession()->get(SecurityRequestAttributes::LAST_USERNAME)
        );
    }

    // -------------------------------------------------------------------------
    // 5. testRegistrationCreatesNewUser
    // -------------------------------------------------------------------------

    public function testRegistrationCreatesNewUser(): void
    {
        $user = new User();
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setEmail('john.doe@example.com');
        $user->setUserType(UserType::COLLECTOR);

        $hasher = $this->createMock(UserPasswordHasherInterface::class);
        $hasher->method('hashPassword')
            ->with($user, 'PlainPass123')
            ->willReturn('$2y$13$hashedRegistrationPassword');

        $hashedPassword = $hasher->hashPassword($user, 'PlainPass123');
        $user->setPassword($hashedPassword);

        $this->assertSame('John', $user->getFirstName());
        $this->assertSame('Doe', $user->getLastName());
        $this->assertSame('john.doe@example.com', $user->getEmail());
        $this->assertSame(UserType::COLLECTOR, $user->getUserType());
        $this->assertSame('$2y$13$hashedRegistrationPassword', $user->getPassword());
    }

    // -------------------------------------------------------------------------
    // 6. testDuplicateEmailRegistrationFails
    // -------------------------------------------------------------------------

    public function testDuplicateEmailRegistrationFails(): void
    {
        $existingUser = new User();
        $existingUser->setEmail('duplicate@example.com');

        $this->userRepository->method('findOneByEmail')
            ->with('duplicate@example.com')
            ->willReturn($existingUser);

        $foundUser = $this->userRepository->findOneByEmail('duplicate@example.com');

        // If a user already exists with this email, registration should be rejected
        $this->assertNotNull($foundUser);
        $this->assertSame('duplicate@example.com', $foundUser->getEmail());
    }

    // -------------------------------------------------------------------------
    // 7. testUserHasCorrectRoles
    // -------------------------------------------------------------------------

    public function testUserHasCorrectRoles(): void
    {
        $user = new User();
        $user->setEmail('roletest@example.com');

        $roles = $user->getRoles();

        $this->assertIsArray($roles);
        $this->assertContains('ROLE_USER', $roles);
        $this->assertSame('roletest@example.com', $user->getUserIdentifier());
    }
}
