<?php

namespace Refinder\LaravelSdk\Contracts;

interface RefinderClientInterface
{
    /**
     * Send a GET request to the Refinder API.
     *
     * @param  string  $endpoint
     * @param  array  $query
     * @return array
     */
    public function get(string $endpoint, array $query = []): array;

    /**
     * Send a POST request to the Refinder API.
     *
     * @param  string  $endpoint
     * @param  array  $data
     * @return array
     */
    public function post(string $endpoint, array $data = []): array;
}
