<?php

declare(strict_types=1);

/**
 * Escapes a value for HTML text and attribute context. Every value printed in a view goes through it.
 */
function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
