<?php
namespace App\DTO;

class Customer
{
    public function __construct(
        public int $id,
        public int $nationality_id,
        public string $name,
        public string $dob, // ISO date (YYYY-MM-DD)
        public string $phone_number,
        public string $email,
    ) {}
}
