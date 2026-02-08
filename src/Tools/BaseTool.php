<?php

namespace Refinder\LaravelSdk\Tools;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Refinder\LaravelSdk\DTOs\ToolExecution;
use Refinder\LaravelSdk\Events\ToolExecuted;
use Refinder\LaravelSdk\Events\ToolExecutionFailed;
use Refinder\LaravelSdk\Exceptions\RefinderException;
use Refinder\LaravelSdk\RefinderClient;

abstract class BaseTool
{
    protected string $slug;
    protected RefinderClient $client;
    protected bool $cacheEnabled;
    protected int $cacheTtl;
    protected string $cachePrefix;
    protected bool $eventsEnabled;

    public function __construct(RefinderClient $client)
    {
        $this->client = $client;
        $this->cacheEnabled = config('refinder.cache.enabled', false);
        $this->cacheTtl = config('refinder.cache.ttl', 60);
        $this->cachePrefix = config('refinder.cache.prefix', 'refinder_');
        $this->eventsEnabled = config('refinder.events', true);
    }

    /**
     * Execute the tool with optional caching and event dispatch.
     */
    protected function executeWithMiddleware(array $data): ToolExecution
    {
        // Check cache first
        if ($this->cacheEnabled) {
            $cacheKey = $this->buildCacheKey($data);
            $cached = Cache::get($cacheKey);

            if ($cached instanceof ToolExecution) {
                return $cached;
            }
        }

        try {
            $response = $this->client->post("tools/{$this->slug}/execute", $data);
            $execution = ToolExecution::fromApiResponse($response['data']);

            // Cache successful executions
            if ($this->cacheEnabled && $execution->isCompleted()) {
                Cache::put($cacheKey ?? $this->buildCacheKey($data), $execution, now()->addMinutes($this->cacheTtl));
            }

            // Dispatch success event
            if ($this->eventsEnabled) {
                Event::dispatch(new ToolExecuted(
                    tool: $this->slug,
                    executionId: $execution->id,
                    tokensUsed: $execution->usage->totalTokens,
                    executionTimeMs: $execution->usage->executionTimeMs,
                ));
            }

            return $execution;
        } catch (RefinderException $e) {
            // Dispatch failure event
            if ($this->eventsEnabled) {
                Event::dispatch(new ToolExecutionFailed(
                    tool: $this->slug,
                    errorCode: $e->errorCode,
                    errorMessage: $e->getMessage(),
                    executionId: property_exists($e, 'executionId') ? $e->executionId : null,
                ));
            }

            throw $e;
        }
    }

    /**
     * Build a cache key for the given input data.
     */
    protected function buildCacheKey(array $data): string
    {
        return $this->cachePrefix
            . 'tool_'
            . $this->slug
            . '_'
            . md5(json_encode($data));
    }

    /**
     * Get the tool slug.
     */
    public function getSlug(): string
    {
        return $this->slug;
    }
}
