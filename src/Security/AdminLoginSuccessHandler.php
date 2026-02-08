<?php

namespace App\Security;

use App\Entity\AdminAccount;
use App\Enum\AdminType;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class AdminLoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function __construct(
        private RouterInterface $router
    ) {
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token): Response
    {
        $user = $token->getUser();

        if ($user instanceof AdminAccount && $user->getAdminType() === AdminType::EVENT_MANAGER) {
            return new RedirectResponse($this->router->generate('app_event_index'));
        }

        return new RedirectResponse($this->router->generate('app_admin_dashboard'));
    }
}
