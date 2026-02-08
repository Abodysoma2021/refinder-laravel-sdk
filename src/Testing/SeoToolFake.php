<?php

namespace Refinder\LaravelSdk\Testing;

use Refinder\LaravelSdk\DTOs\SeoInput;
use Refinder\LaravelSdk\DTOs\ToolExecution;

class SeoToolFake
{
    protected RefinderFake $fake;

    public function __construct(RefinderFake $fake)
    {
        $this->fake = $fake;
    }

    /**
     * Execute the SEO tool (fake).
     */
    public function execute(array|SeoInput $input): ToolExecution
    {
        $data = $input instanceof SeoInput ? $input->toArray() : $input;

        return $this->fake->recordExecution('seo', $data);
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
