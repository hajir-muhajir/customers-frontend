<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FamilyUpdateRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'relation' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date', 'before:today'],
        ];
    }
}
