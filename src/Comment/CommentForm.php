<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\Comment;

use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Validation\Validator;

/**
 * The submitted comment form: one object instead of a loose array passed from controller to repository.
 */
final readonly class CommentForm
{
    public function __construct(
        public string $name = '',
        public string $email = '',
        public string $website = '',
        public string $text = '',
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            $request->post('name'),
            $request->post('email'),
            $request->post('url'),
            $request->post('comment'),
        );
    }

    /**
     * @return array<string, string> field => message; empty when the form is valid
     */
    public function validate(): array
    {
        return new Validator()
            ->required('name', $this->name, 'Enter your name.')
            ->maxLength('name', $this->name, 100, 'The name can be at most 100 characters long.')
            ->required('email', $this->email, 'Enter your email address.')
            ->email('email', $this->email, 'Enter a valid email address.')
            ->maxLength('email', $this->email, 255, 'The email address can be at most 255 characters long.')
            ->optionalHttpUrl('url', $this->website, 'Enter a website starting with http:// or https://.')
            ->maxLength('url', $this->website, 255, 'The website can be at most 255 characters long.')
            ->required('comment', $this->text, 'Write a comment.')
            ->maxLength('comment', $this->text, 2000, 'A comment can be at most 2000 characters long.')
            ->errors();
    }
}
