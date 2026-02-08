<?php

namespace Refinder\LaravelSdk\DTOs;

class SeoOutput
{
    public function __construct(
        public readonly string $metaTitle,
        public readonly string $metaDescription,
        public readonly SeoKeywords $keywords,
        public readonly SeoContentAnalysis $contentAnalysis,
        public readonly array $optimizationSuggestions,  // array of SeoSuggestion
        public readonly SeoHeadingStructure $headingStructure,
        public readonly SeoScore $seoScore,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            metaTitle: $data['meta_title'],
            metaDescription: $data['meta_description'],
            keywords: SeoKeywords::fromArray($data['keywords']),
            contentAnalysis: SeoContentAnalysis::fromArray($data['content_analysis']),
            optimizationSuggestions: array_map(
                fn ($s) => SeoSuggestion::fromArray($s),
                $data['optimization_suggestions'] ?? []
            ),
            headingStructure: SeoHeadingStructure::fromArray($data['heading_structure']),
            seoScore: SeoScore::fromArray($data['seo_score']),
        );
    }
}
