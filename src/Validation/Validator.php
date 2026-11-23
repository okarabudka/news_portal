<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Validation;

/**
 * Collects the first failed rule per field. Rules on a field that already failed are skipped.
 */
final class Validator
{
    /** @var array<string, string> field => message */
    private array $errors = [];

    public function required(string $field, string $value, string $message): self
    {
        return $this->check($field, $value !== '', $message);
    }

    public function maxLength(string $field, string $value, int $max, string $message): self
    {
        return $this->check($field, mb_strlen($value) <= $max, $message);
    }

    public function email(string $field, string $value, string $message): self
    {
        return $this->check($field, filter_var($value, FILTER_VALIDATE_EMAIL) !== false, $message);
    }

    /**
     * Empty is allowed; otherwise only http(s), so a stored link can never be javascript: or data:.
     */
    public function optionalHttpUrl(string $field, string $value, string $message): self
    {
        $valid = $value === ''
            || (filter_var($value, FILTER_VALIDATE_URL) !== false && preg_match('~^https?://~i', $value) === 1);

        return $this->check($field, $valid, $message);
    }

    /**
     * @return array<string, string>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    private function check(string $field, bool $valid, string $message): self
    {
        if (!$valid && !isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }

        return $this;
    }
}
