<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['nullable', 'string', 'required_without:email'],
            'email' => ['nullable', 'email', 'required_without:username'],
            'password' => ['required', 'string'],
        ];
    }
}
