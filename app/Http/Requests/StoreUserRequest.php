<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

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
            'cpf' => ['required', 'string', 'size:14', 'unique:users,cpf', new \App\Rules\CPFValidate()],
            'email' => 'required|string|email|max:255|unique:users,email',
            'born_at' => 'required|date',
            'password' => 'required|string|min:8|confirmed',
            'cep' => 'required|string|size:9',
            'number' => 'required|string|max:20',
            'complement' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'neighborhood' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|size:2',
        ];
    }
}
