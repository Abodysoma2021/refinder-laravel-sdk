# Changelog

All notable changes to `refinder/laravel-sdk` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-02-08

### Added
- Initial release of the Refinder Laravel SDK.
- SEO Tool with `basic()`, `advanced()`, and `technical()` depth levels.
- Complete DTO layer for all API responses.
- Custom exception hierarchy for error handling.
- Event dispatching for tool executions (`ToolExecuted`, `ToolExecutionFailed`, `RateLimitApproaching`).
- Response caching support via Laravel's cache system.
- `Refinder` facade for quick access.
- `RefinderFake` for testing with assertions.
- Platform info, subscription, usage, and execution history endpoints.
- Automatic retry on 5xx errors and connection failures.
- Configuration file with full customization options.
