<?php

declare(strict_types=1);

use Okarabudka\NewsPortal\Database\DatabaseConfig;
use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Kernel;
use Okarabudka\NewsPortal\Security\AdminAuth;
use Okarabudka\NewsPortal\Session\NativeSession;

require dirname(__DIR__) . '/vendor/autoload.php';

$request = Request::fromGlobals();

// The built-in server serves existing files itself when the router script returns false.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . $request->path)) {
    return false;
}

$env = getenv();
$session = new NativeSession();
$kernel = new Kernel(DatabaseConfig::fromEnvironment($env)->connect(), $session, AdminAuth::fromEnvironment($session, $env));
$kernel->handle($request)->send();
