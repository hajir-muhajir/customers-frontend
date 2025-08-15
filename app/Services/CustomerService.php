<?php
namespace App\Services;

use App\DTO\Customer;

class CustomerService
{
    public function __construct(private ApiClient $api) {}

    public function list(string $q = '', int $page = 1, int $per_page = 20): array
    {
        $json = $this->api->get('/api/v1/customers', compact('q','page','per_page'));
        $items = array_map(function($c){
            return new Customer(
                $c['id'], $c['nationality_id'], $c['name'],
                substr($c['dob'], 0, 10), $c['phone_number'], $c['email']
            );
        }, $json['data'] ?? []);
        return [
            'data' => $items,
            'meta' => $json['meta'] ?? ['page'=>$page,'per_page'=>$per_page,'total'=>count($items)],
        ];
    }

    public function find(int $id): Customer
    {
        $c = $this->api->get("/api/v1/customers/{$id}");
        return new Customer(
            $c['id'], $c['nationality_id'], $c['name'],
            substr($c['dob'],0,10), $c['phone_number'], $c['email']
        );
    }

    public function create(array $payload): int
    {
        $res = $this->api->post('/api/v1/customers', $payload);
        return (int) ($res['id'] ?? 0);
    }

    public function update(int $id, array $payload): void
    {
        $this->api->put("/api/v1/customers/{$id}", $payload);
    }

    public function delete(int $id): void
    {
        $this->api->delete("/api/v1/customers/{$id}");
    }
}
