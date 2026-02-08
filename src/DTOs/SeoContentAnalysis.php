<?php

namespace Refinder\LaravelSdk\DTOs;

class SeoContentAnalysis
{
    public function __construct(
        public readonly string $readabilityScore,     // excellent, good, needs_improvement
        public readonly string $wordCountAssessment,
        public readonly string $contentQuality,       // high, medium, low
        public readonly array $keyTopicsCovered,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            readabilityScore: $data['readability_score'],
            wordCountAssessment: $data['word_count_assessment'],
            contentQuality: $data['content_quality'],
            keyTopicsCovered: $data['key_topics_covered'] ?? [],
        );
    }
}
