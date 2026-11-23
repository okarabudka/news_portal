<?php

declare(strict_types=1);

namespace Okarabudka\NewsPortal\View;

use RuntimeException;

/**
 * Renders a PHP template into the shared layout. Templates print values only through e().
 */
final readonly class View
{
    /**
     * @param array<string, mixed> $shared variables available in every template and the layout
     */
    public function __construct(
        private string $templateDir,
        private array $shared = [],
    ) {}

    /**
     * @param array<string, mixed> $params variables available in the template
     */
    public function render(string $template, array $params = [], string $title = 'News Portal'): string
    {
        $content = $this->renderFile($template, $params + $this->shared);

        return $this->renderFile('layout', ['content' => $content, 'title' => $title] + $this->shared);
    }

    /**
     * @param array<string, mixed> $params
     */
    private function renderFile(string $template, array $params): string
    {
        $file = $this->templateDir . '/' . $template . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Template not found: $template");
        }

        ob_start();
        try {
            (static function (string $__file, array $__params): void {
                extract($__params);
                require $__file;
            })($file, $params);

            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }
}
