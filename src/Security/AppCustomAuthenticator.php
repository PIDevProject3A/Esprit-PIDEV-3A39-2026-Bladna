<?php

namespace App\Security;

use App\Repository\EventRepository;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\SecurityRequestAttributes;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class AppCustomAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    public const LOGIN_ROUTE = 'app_login';

    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
        private UserRepository $userRepository,
        private EventRepository $eventRepository,
        private \Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface $jwtManager
    )
    {
    }

    public function supports(Request $request): bool
    {
        return self::LOGIN_ROUTE === $request->attributes->get('_route')
            && $request->isMethod('POST');
    }

    public function authenticate(Request $request): Passport
    {
        $loginData = $request->request->all('login_form');
        if (empty($loginData)) {
            // Fallback for non-form-type logins (like the admin login)
            $email = $request->request->get('email', '');
            $password = $request->request->get('password', '');
            $csrfToken = $request->request->get('_csrf_token', '');
        } else {
            $email = (string) ($loginData['email'] ?? '');
            $password = (string) ($loginData['password'] ?? '');
            $csrfToken = (string) ($loginData['_csrf_token'] ?? '');
        }

        $request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, $email);

        return new Passport(
            new UserBadge($email, function (string $userIdentifier) {
                return $this->userRepository->findOneByEmail($userIdentifier);
            }),
            new PasswordCredentials($password),
            [
                new CsrfTokenBadge('authenticate', $csrfToken),
                new RememberMeBadge(),
            ]
        );
    }

        // Redirection spécifique selon le rôle
        if ($user instanceof \App\Entity\AdminAccount && in_array('ROLE_ADMIN_EVENT_MANAGER', $user->getRoles())) {
            $response = new RedirectResponse($this->urlGenerator->generate('app_event_index'));
        } elseif ($user instanceof \App\Entity\AdminAccount) {
            $response = new RedirectResponse($this->urlGenerator->generate('app_admin_dashboard'));
        } elseif ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
            $response = new RedirectResponse($targetPath);
        } else {
            $response = new RedirectResponse($this->urlGenerator->generate('app_dashboard'));
        }

        // Ajouter le cookie JWT
        $response->headers->setCookie(
            \Symfony\Component\HttpFoundation\Cookie::create('BEARER')
                ->withValue($jwtToken)
                ->withExpires(time() + 3600)
                ->withPath('/')
                ->withHttpOnly(true)
                ->withSameSite('lax')
        );

        return $response;

    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }
}
