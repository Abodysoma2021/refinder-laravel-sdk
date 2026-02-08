<?php

namespace Refinder\LaravelSdk\Facades;

use Illuminate\Support\Facades\Facade;
use Refinder\LaravelSdk\Testing\RefinderFake;

/**
 * @method static \Refinder\LaravelSdk\Tools\SeoTool seo()
 * @method static \Refinder\LaravelSdk\DTOs\PlatformInfo me()
 * @method static \Refinder\LaravelSdk\DTOs\SubscriptionInfo subscription()
 * @method static \Refinder\LaravelSdk\DTOs\UsageSummary usage(?string $from = null, ?string $to = null)
 * @method static \Refinder\LaravelSdk\DTOs\PaginatedResult executions(int $perPage = 20, int $page = 1)
 * @method static \Refinder\LaravelSdk\DTOs\ToolExecution execution(string $uuid)
 * @method static array tools()
 *
 * @see \Refinder\LaravelSdk\RefinderManager
 */
class Refinder extends Facade
{
    /**
     * Replace the bound instance with a fake for testing.
     */
    public static function fake(): RefinderFake
    {
        $fake = new RefinderFake();

        static::swap($fake);

        return $fake;
    }

    protected static function getFacadeAccessor(): string
    {
        return 'refinder';
    }
}
