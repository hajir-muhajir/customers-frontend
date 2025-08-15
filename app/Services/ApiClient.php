<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiClient
{
    private string $base;
    private string $key;

    public function __construct()
    {
        $this->base = rtrim(config('services.customers.base'), '/');
        $this->key  = (string) config('services.customers.key');
    }

    public function get(string $path, array $query = [])
    {
        return Http::withHeaders(['X-API-Key' => $this->key])
            ->retry(2, 200)
            ->timeout(10)
            ->get($this->base.$path, $query)
            ->throw()
            ->json();
    }

    public function post(string $path, array $payload = [])
    {
        return Http::withHeaders([
                'X-API-Key' => $this->key,
                'Content-Type' => 'application/json',
            ])
            ->retry(2, 200)
            ->timeout(10)
            ->post($this->base.$path, $payload)
            ->throw()
            ->json();
    }

    public function put(string $path, array $payload = [])
    {

        return Http::withHeaders(['X-API-Key' => $this->key])
            ->retry(2, 200)
            ->timeout(10)
            ->put($this->base.$path, $payload)
            ->throw()
            ->json();
    }

    public function delete(string $path)
    {
        return Http::withHeaders(['X-API-Key' => $this->key])
            ->retry(2, 200)
            ->timeout(10)
            ->delete($this->base.$path)
            ->throw()
            ->json();
    }
}
