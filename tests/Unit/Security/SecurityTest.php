<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Tests\Unit\Security;

use Okarabudka\NewsPortal\Security\AdminAuth;
use Okarabudka\NewsPortal\Security\CsrfToken;
use Okarabudka\NewsPortal\Tests\Support\ArraySession;
use PHPUnit\Framework\TestCase;

final class SecurityTest extends TestCase
{
    public function testTheCsrfTokenIsStablePerSessionAndAcceptsOnlyItself(): void
    {
        $csrf = new CsrfToken(new ArraySession());
        $token = $csrf->value();

        self::assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $token);
        self::assertSame($token, $csrf->value());
        self::assertTrue($csrf->isValid($token));
        self::assertFalse($csrf->isValid(''));
        self::assertFalse($csrf->isValid(strrev($token)));
        self::assertFalse(new CsrfToken(new ArraySession())->isValid($token), 'a token from another session');
    }

    public function testNoTokenIsValidBeforeOneWasIssued(): void
    {
        self::assertFalse(new CsrfToken(new ArraySession())->isValid(''));
    }

    public function testTheAdminLogsInWithTheConfiguredCredentialsAndGetsANewSessionId(): void
    {
        $session = new ArraySession();
        $auth = new AdminAuth($session, 'admin', 'secret');

        self::assertFalse($auth->login('admin', 'wrong'));
        self::assertFalse($auth->login('other', 'secret'));
        self::assertFalse($auth->isAdmin());
        self::assertSame(0, $session->regenerations);

        self::assertTrue($auth->login('admin', 'secret'));
        self::assertTrue($auth->isAdmin());
        self::assertSame(1, $session->regenerations);

        $auth->logout();
        self::assertFalse($auth->isAdmin());
        self::assertSame(2, $session->regenerations);
    }

    public function testAnEmptyPasswordDisablesTheLogin(): void
    {
        $auth = AdminAuth::fromEnvironment(new ArraySession(), ['ADMIN_USERNAME' => 'admin']);

        self::assertFalse($auth->login('admin', ''));
        self::assertFalse($auth->isAdmin());
    }
}
