<?php
namespace App\DTO;

class Nationality
{
    public function __construct(
        public int $id,
        public string $name,
        public string $code
    ) {}
}
