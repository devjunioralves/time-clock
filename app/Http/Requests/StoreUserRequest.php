<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'cpf' => ['required', 'string', 'size:14', 'unique:users', new \App\Rules\CPFValidate()],
            'born_at' => 'required|date',
            'cep' => 'required|string|size:9',
            'number' => 'required|string|max:20',
            'complement' => 'nullable|string|max:255',
        ];
    }
}
