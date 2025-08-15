<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerUpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'nationality_id' => (int) $this->nationality_id,
        ]);
    }

    public function rules(): array
    {
        return [
            'nationality_id' => ['required','integer','min:1'],
            'name' => ['required','string','max:255'],
            'dob' => ['required','date','before:today'],
            'phone_number' => ['required','regex:/^\+?\d{9,15}$/'],
            'email' => ['required','email'],
        ];
    }
}
