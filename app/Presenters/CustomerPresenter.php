<?php
namespace App\Presenters;

use App\DTO\Customer;

class CustomerPresenter
{
    public static function forTable(Customer $c): array
    {
        return [
            'id' => $c->id,
            'name' => $c->name,
            'dob' => $c->dob,
            'phone_number' => $c->phone_number,
            'email' => $c->email,
        ];
    }
}
