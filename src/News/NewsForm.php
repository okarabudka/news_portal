<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\News;

use Okarabudka\NewsPortal\Http\Request;
use Okarabudka\NewsPortal\Validation\Validator;

/**
 * The submitted news form: one object instead of a loose array passed from controller to repository.
 */
final readonly class NewsForm
{
    public function __construct(
        public string $title = '',
        public string $summary = '',
        public string $content = '',
        public string $authorName = '',
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            $request->post('title'),
            $request->post('short_content'),
            $request->post('content'),
            $request->post('author_name'),
        );
    }

    /**
     * @return array<string, string> field => message; empty when the form is valid
     */
    public function validate(): array
    {
        return new Validator()
            ->required('author_name', $this->authorName, 'Enter the author name.')
            ->maxLength('author_name', $this->authorName, 100, 'The author name can be at most 100 characters long.')
            ->required('title', $this->title, 'Enter a title.')
            ->maxLength('title', $this->title, 255, 'The title can be at most 255 characters long.')
            ->required('short_content', $this->summary, 'Enter a summary.')
            ->maxLength('short_content', $this->summary, 500, 'The summary can be at most 500 characters long.')
            ->required('content', $this->content, 'Enter the text.')
            ->errors();
    }
}
