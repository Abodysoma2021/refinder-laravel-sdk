<?php

namespace Refinder\LaravelSdk;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Refinder\LaravelSdk\Contracts\RefinderClientInterface;

class RefinderClient implements RefinderClientInterface
{
    protected string $baseUrl;
    protected string $apiKey;
    protected int $timeout;
    protected int $retries;
    protected int $retryDelay;

    public function __construct(array $config)
    {
        $this->baseUrl = rtrim($config['base_url'], '/');
        $this->apiKey = $config['api_key'];
        $this->timeout = $config['timeout'] ?? 120;
        $this->retries = $config['retries'] ?? 2;
        $this->retryDelay = $config['retry_delay_ms'] ?? 1000;
    }

    public function get(string $endpoint, array $query = []): array
    {
        return $this->request('GET', $endpoint, query: $query);
    }

    public function post(string $endpoint, array $data = []): array
    {
        return $this->request('POST', $endpoint, data: $data);
    }

    protected function request(
        string $method,
        string $endpoint,
        array $data = [],
        array $query = [],
    ): array {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

        try {
            $response = $this->httpClient()
                ->withQueryParameters($query)
                ->{strtolower($method)}($url, $data);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            throw new Exceptions\ConnectionException(
                'Unable to connect to Refinder API: ' . $e->getMessage()
            );
        }

        if ($response->failed()) {
            $this->handleErrorResponse($response);
        }

        return $response->json();
    }

    protected function httpClient(): PendingRequest
    {
        return Http::withHeaders($this->buildHeaders())
            ->timeout($this->timeout)
            ->retry($this->retries, $this->retryDelay, function ($exception, $request) {
                // Only retry on 5xx and connection errors, never on 4xx
                return $exception instanceof \Illuminate\Http\Client\ConnectionException
                    || ($exception instanceof \Illuminate\Http\Client\RequestException
                        && $exception->response->status() >= 500);
            });
    }

    protected function buildHeaders(): array
    {
        return [
            'X-API-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => 'RefinderLaravelSDK/1.0.0',
        ];
    }

    protected function handleErrorResponse($response): never
    {
        $status = $response->status();
        $body = $response->json();
        $errorCode = $body['error']['code'] ?? 'UNKNOWN';
        $errorMessage = $body['error']['message'] ?? 'Unknown error';
        $errorDetails = $body['error']['details'] ?? null;

        throw match (true) {
            $status === 401 => new Exceptions\AuthenticationException($errorMessage, $errorCode),
            $status === 403 => new Exceptions\SubscriptionException($errorMessage, $errorCode),
            $status === 422 => new Exceptions\ValidationException($errorMessage, $errorCode, $errorDetails),
            $status === 429 => new Exceptions\RateLimitException(
                $errorMessage,
                $errorCode,
                $body['error']['limit'] ?? null,
                $body['error']['current'] ?? null,
            ),
            $status === 404 => new Exceptions\RefinderException($errorMessage, $errorCode, $status),
            $status === 502 => new Exceptions\ToolException($errorMessage, $errorCode, $body['error']['execution_id'] ?? null),
            default => new Exceptions\RefinderException($errorMessage, $errorCode, $status),
        };
    }

    /**
     * Get the configured base URL.
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * Get the configured API key (masked).
     */
    public function getMaskedApiKey(): string
    {
        return substr($this->apiKey, 0, 8) . str_repeat('*', max(0, strlen($this->apiKey) - 12)) . substr($this->apiKey, -4);
    }
}
