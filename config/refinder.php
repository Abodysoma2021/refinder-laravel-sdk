<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Refinder API Key
    |--------------------------------------------------------------------------
    |
    | Your platform's API key issued by Refinder AI Tools.
    | Obtain this from the Refinder dashboard or your account admin.
    | Format: rfnd_XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
    |
    */
    'api_key' => env('REFINDER_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Refinder API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL of the Refinder AI Tools API.
    | Do not include a trailing slash.
    |
    */
    'base_url' => env('REFINDER_BASE_URL', 'https://api.refinder.ai/api/v1'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout (seconds)
    |--------------------------------------------------------------------------
    |
    | Maximum time to wait for a response from the Refinder API.
    | Tool executions (especially SEO) can take 10-30 seconds.
    |
    */
    'timeout' => env('REFINDER_TIMEOUT', 120),

    /*
    |--------------------------------------------------------------------------
    | Retry Configuration
    |--------------------------------------------------------------------------
    |
    | Number of times to retry failed requests and delay between retries.
    | Only retries on 5xx errors and timeouts. Never retries 4xx errors.
    |
    */
    'retries' => env('REFINDER_RETRIES', 2),
    'retry_delay_ms' => env('REFINDER_RETRY_DELAY', 1000),

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Enable response caching for identical tool inputs.
    | Uses Laravel's cache system. TTL in minutes.
    |
    */
    'cache' => [
        'enabled' => env('REFINDER_CACHE_ENABLED', false),
        'ttl' => env('REFINDER_CACHE_TTL', 60),       // minutes
        'prefix' => 'refinder_',
    ],

    /*
    |--------------------------------------------------------------------------
    | Event Dispatching
    |--------------------------------------------------------------------------
    |
    | When enabled, the package dispatches Laravel events after tool executions.
    |
    */
    'events' => env('REFINDER_EVENTS', true),

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Log channel for Refinder-related logs. Set to null to use default channel.
    |
    */
    'log_channel' => env('REFINDER_LOG_CHANNEL', null),

];
