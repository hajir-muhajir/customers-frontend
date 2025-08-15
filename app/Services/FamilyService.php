<?php
namespace App\Services;

use App\DTO\FamilyMember;

class FamilyService
{
    public function __construct(private ApiClient $api) {}

    public function list(int $customerId, int $page=1, int $per_page=10): array
    {
        $json = $this->api->get("/api/v1/customers/{$customerId}/families", compact('page','per_page'));
        $items = array_map(fn($f)=> new FamilyMember($f['id'],$f['relation'],$f['name'],$f['dob']), $json['data'] ?? []);
        return ['data'=>$items,'meta'=>$json['meta'] ?? ['page'=>$page,'per_page'=>$per_page,'total'=>count($items)]];
    }

    public function create(int $customerId, array $payload): int
    {
        $res = $this->api->post("/api/v1/customers/{$customerId}/families", $payload);
        return (int) ($res['id'] ?? 0);
    }

    public function update(int $customerId, int $id, array $payload): void
    {
        $this->api->put("/api/v1/customers/{$customerId}/families/{$id}", $payload);
    }

    public function delete(int $customerId, int $id): void
    {
        $this->api->delete("/api/v1/customers/{$customerId}/families/{$id}");
    }
}
