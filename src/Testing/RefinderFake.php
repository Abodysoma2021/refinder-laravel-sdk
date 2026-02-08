<?php

namespace Refinder\LaravelSdk\Testing;

use PHPUnit\Framework\Assert as PHPUnit;
use Refinder\LaravelSdk\DTOs\ExecutionModel;
use Refinder\LaravelSdk\DTOs\ExecutionUsage;
use Refinder\LaravelSdk\DTOs\PaginatedResult;
use Refinder\LaravelSdk\DTOs\PlatformInfo;
use Refinder\LaravelSdk\DTOs\SeoOutput;
use Refinder\LaravelSdk\DTOs\SubscriptionInfo;
use Refinder\LaravelSdk\DTOs\SubscriptionPlan;
use Refinder\LaravelSdk\DTOs\ToolExecution;
use Refinder\LaravelSdk\DTOs\UsageSummary;

class RefinderFake
{
    protected array $fakeResponses = [];
    protected array $executedTools = [];

    /**
     * Access a fake SEO tool.
     */
    public function seo(): SeoToolFake
    {
        return new SeoToolFake($this);
    }

    /**
     * Queue a fake tool execution response.
     */
    public function fakeToolExecution(string $tool, array $output): self
    {
        $this->fakeResponses[$tool] = $output;

        return $this;
    }

    /**
     * Record a tool execution.
     */
    public function recordExecution(string $tool, array $input): ToolExecution
    {
        $this->executedTools[] = ['tool' => $tool, 'input' => $input];

        $output = $this->fakeResponses[$tool] ?? $this->defaultSeoOutput();

        return new ToolExecution(
            id: fake()->uuid(),
            tool: $tool,
            status: 'completed',
            input: $input,
            output: SeoOutput::fromArray($output),
            error: null,
            usage: new ExecutionUsage(
                inputTokens: 522,
                outputTokens: 754,
                totalTokens: 1276,
                executionTimeMs: 14583,
            ),
            model: new ExecutionModel(
                name: 'Qwen Plus',
                provider: 'alibaba',
            ),
            createdAt: now()->toIso8601String(),
        );
    }

    /**
     * Get fake platform info.
     */
    public function me(): PlatformInfo
    {
        return new PlatformInfo(
            id: 1,
            name: 'Test Platform',
            slug: 'test-platform',
            website: 'https://test.example.com',
            description: 'Test platform for unit tests.',
            isActive: true,
            subscription: [
                'plan' => 'Pro',
                'status' => 'active',
            ],
            createdAt: now()->toIso8601String(),
        );
    }

    /**
     * Get fake subscription info.
     */
    public function subscription(): SubscriptionInfo
    {
        return new SubscriptionInfo(
            plan: new SubscriptionPlan(
                name: 'Pro',
                slug: 'pro',
                maxRequestsPerMonth: 1000,
                maxRequestsPerDay: 100,
                features: ['advanced_seo', 'api_access', 'priority_support'],
            ),
            status: 'active',
            startsAt: now()->toIso8601String(),
            endsAt: now()->addYear()->toIso8601String(),
            trialEndsAt: null,
        );
    }

    /**
     * Get fake usage summary.
     */
    public function usage(?string $from = null, ?string $to = null): UsageSummary
    {
        return new UsageSummary(
            totalRequests: count($this->executedTools),
            totalTokens: count($this->executedTools) * 1276,
            totalCost: count($this->executedTools) * 0.002,
            periodFrom: $from ?? now()->startOfMonth()->toDateString(),
            periodTo: $to ?? now()->toDateString(),
            daily: [],
        );
    }

    /**
     * Get fake executions list.
     */
    public function executions(int $perPage = 20, int $page = 1): PaginatedResult
    {
        return new PaginatedResult(
            items: [],
            currentPage: $page,
            lastPage: 1,
            perPage: $perPage,
            total: 0,
        );
    }

    /**
     * Get fake single execution.
     */
    public function execution(string $uuid): ToolExecution
    {
        return new ToolExecution(
            id: $uuid,
            tool: 'seo',
            status: 'completed',
            input: [],
            output: SeoOutput::fromArray($this->defaultSeoOutput()),
            error: null,
            usage: new ExecutionUsage(522, 754, 1276, 14583),
            model: new ExecutionModel('Qwen Plus', 'alibaba'),
            createdAt: now()->toIso8601String(),
        );
    }

    /**
     * Get fake tools list.
     */
    public function tools(): array
    {
        return [
            [
                'slug' => 'seo',
                'name' => 'SEO Tool',
                'description' => 'Automate and standardize SEO generation using AI.',
                'version' => '1.0.0',
                'is_active' => true,
            ],
        ];
    }

    /**
     * Assert that a specific tool was executed.
     */
    public function assertToolExecuted(string $tool): void
    {
        $executed = collect($this->executedTools)->where('tool', $tool);

        PHPUnit::assertTrue(
            $executed->isNotEmpty(),
            "Expected tool [{$tool}] to be executed, but it was not."
        );
    }

    /**
     * Assert the tool was executed a specific number of times.
     */
    public function assertToolExecutedCount(string $tool, int $count): void
    {
        $executed = collect($this->executedTools)->where('tool', $tool);

        PHPUnit::assertCount(
            $count,
            $executed,
            "Expected tool [{$tool}] to be executed {$count} time(s), but it was executed {$executed->count()} time(s)."
        );
    }

    /**
     * Assert no tools were executed.
     */
    public function assertNothingExecuted(): void
    {
        PHPUnit::assertEmpty(
            $this->executedTools,
            'Expected no tools to be executed, but ' . count($this->executedTools) . ' were executed.'
        );
    }

    /**
     * Default SEO output for fakes.
     */
    protected function defaultSeoOutput(): array
    {
        return [
            'meta_title' => 'Default Fake SEO Title - Optimized for Testing',
            'meta_description' => 'This is a default fake meta description generated for testing purposes. It contains enough characters to be realistic.',
            'keywords' => [
                'primary' => ['test keyword', 'fake seo', 'unit testing'],
                'secondary' => ['laravel testing', 'seo automation', 'ai tools', 'content optimization', 'meta tags'],
                'long_tail' => ['automated seo testing tools', 'laravel seo package testing', 'ai powered seo analysis'],
            ],
            'content_analysis' => [
                'readability_score' => 'good',
                'word_count_assessment' => 'Content length is adequate for the topic.',
                'content_quality' => 'medium',
                'key_topics_covered' => ['testing', 'automation', 'SEO'],
            ],
            'optimization_suggestions' => [
                [
                    'category' => 'content',
                    'priority' => 'high',
                    'suggestion' => 'Add more detailed examples',
                    'details' => 'Including specific examples would improve content quality and engagement.',
                ],
            ],
            'heading_structure' => [
                'suggested_h1' => 'Comprehensive Guide to SEO Testing',
                'suggested_h2s' => ['Getting Started', 'Best Practices', 'Advanced Techniques'],
                'suggested_h3s' => ['Setup Requirements', 'Configuration Options'],
            ],
            'seo_score' => [
                'overall' => 75,
                'content' => 70,
                'keywords' => 80,
                'structure' => 75,
            ],
        ];
    }
}
