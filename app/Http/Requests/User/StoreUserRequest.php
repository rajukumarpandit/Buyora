<?php

namespace App\Http\Requests\User;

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
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'gender' => 'nullable|in:male,female,other',
            'status' => 'required|in:active,inactive,blocked',
            'password' => 'required|string|min:8|confirmed',
            'avatar' => 'nullable|image|max:2048', // Max 2MB
            'role' => 'required|string|exists:roles,name',
        ];
    }
}
