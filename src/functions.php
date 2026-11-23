<?php

/**
 * Escapes a value for HTML text and attribute context. Every value printed in a view goes through it.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
