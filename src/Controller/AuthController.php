<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Controller;

use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Http\Response;
use Okarabudka\NewsPortal\Security\AdminAuth;
use Okarabudka\NewsPortal\View\View;

final readonly class AuthController
{
    public function __construct(
        private AdminAuth $auth,
        private View $view,
    ) {}

    public function loginForm(): Response
    {
        return $this->renderForm('', null);
    }

    public function login(Request $request): Response
    {
        $username = $request->post('username');
        if (!$this->auth->login($username, $request->post('password'))) {
            return $this->renderForm($username, 'Wrong username or password.', 401);
        }

        return Response::redirect('/');
    }

    public function logout(): Response
    {
        $this->auth->logout();

        return Response::redirect('/');
    }

    private function renderForm(string $username, ?string $error, int $status = 200): Response
    {
        return new Response($this->view->render('auth/login', ['username' => $username, 'error' => $error], 'Log in'), $status);
    }
}
