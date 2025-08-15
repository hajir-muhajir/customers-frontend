<?php
namespace App\Services;

use App\DTO\Nationality;

class NationalityService
{
    public function __construct(private ApiClient $api) {}

    /** @return Nationality[] */
    public function all(): array
    {
        $json = $this->api->get('/api/v1/nationalities');
        return array_map(fn($n)=> new Nationality($n['id'],$n['name'],$n['code']), $json ?? []);
    }
}
