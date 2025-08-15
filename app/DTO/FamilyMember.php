<?php
namespace App\DTO;

class FamilyMember
{
    public function __construct(
        public int $id,
        public string $relation,
        public string $name,
        public string $dob,
    ) {}
}
