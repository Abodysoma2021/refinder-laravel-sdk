<?php

namespace Refinder\LaravelSdk;

use Refinder\LaravelSdk\DTOs\PaginatedResult;
use Refinder\LaravelSdk\DTOs\PlatformInfo;
use Refinder\LaravelSdk\DTOs\SubscriptionInfo;
use Refinder\LaravelSdk\DTOs\ToolExecution;
use Refinder\LaravelSdk\DTOs\UsageSummary;
use Refinder\LaravelSdk\Tools\SeoTool;

class RefinderManager
{
    protected RefinderClient $client;
    protected ?SeoTool $seoTool = null;

    public function __construct(RefinderClient $client)
    {
        $this->client = $client;
    }

    /**
     * Access the SEO tool.
     */
    public function seo(): SeoTool
    {
        return $this->seoTool ??= new SeoTool($this->client);
    }

    /**
     * Get platform info.
     */
    public function me(): PlatformInfo
    {
        $response = $this->client->get('me');

        return PlatformInfo::fromApiResponse($response['data']);
    }

    /**
     * Get subscription details.
     */
    public function subscription(): SubscriptionInfo
    {
        $response = $this->client->get('me/subscription');

        return SubscriptionInfo::fromApiResponse($response['data']);
    }

    /**
     * Get usage statistics.
     */
    public function usage(?string $from = null, ?string $to = null): UsageSummary
    {
        $query = array_filter([
            'from' => $from,
            'to' => $to,
        ]);

        $response = $this->client->get('me/usage', $query);

        return UsageSummary::fromApiResponse($response['data']);
    }

    /**
     * Get execution history.
     */
    public function executions(int $perPage = 20, int $page = 1): PaginatedResult
    {
        $response = $this->client->get('me/executions', [
            'per_page' => $perPage,
            'page' => $page,
        ]);

        return PaginatedResult::fromApiResponse($response);
    }

    /**
     * Get a specific execution.
     */
    public function execution(string $uuid): ToolExecution
    {
        $response = $this->client->get("me/executions/{$uuid}");

        return ToolExecution::fromApiResponse($response['data']);
    }

    /**
     * List available tools.
     */
    public function tools(): array
    {
        $response = $this->client->get('tools');

        return $response['data'] ?? [];
    }

    /**
     * Get the underlying HTTP client.
     */
    public function client(): RefinderClient
    {
        return $this->client;
    }
}
