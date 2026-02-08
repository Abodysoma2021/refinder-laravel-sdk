<?php

namespace Refinder\LaravelSdk\Tools;

use Refinder\LaravelSdk\DTOs\SeoInput;
use Refinder\LaravelSdk\DTOs\ToolExecution;

class SeoTool extends BaseTool
{
    protected string $slug = 'seo';

    /**
     * Execute the SEO tool.
     *
     * @param  array|SeoInput  $input
     * @return ToolExecution  Contains ->output (SeoOutput), ->usage, ->id, etc.
     *
     * @throws \Refinder\LaravelSdk\Exceptions\ValidationException
     * @throws \Refinder\LaravelSdk\Exceptions\RateLimitException
     * @throws \Refinder\LaravelSdk\Exceptions\ToolException
     */
    public function execute(array|SeoInput $input): ToolExecution
    {
        $data = $input instanceof SeoInput ? $input->toArray() : $input;

        return $this->executeWithMiddleware($data);
    }

    /**
     * Shorthand: Analyze content with basic depth.
     */
    public function basic(string $content, ?string $language = 'en'): ToolExecution
    {
        return $this->execute([
            'content' => $content,
            'depth' => 'basic',
            'language' => $language,
        ]);
    }

    /**
     * Shorthand: Analyze content with advanced depth.
     */
    public function advanced(string $content, ?string $language = 'en'): ToolExecution
    {
        return $this->execute([
            'content' => $content,
            'depth' => 'advanced',
            'language' => $language,
        ]);
    }

    /**
     * Shorthand: Full technical SEO analysis.
     */
    public function technical(string $content, ?string $language = 'en'): ToolExecution
    {
        return $this->execute([
            'content' => $content,
            'depth' => 'technical',
            'language' => $language,
        ]);
    }
}
