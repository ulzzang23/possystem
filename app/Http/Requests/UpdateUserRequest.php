<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? 'NULL';
        return [
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:100|unique:users,username,' . $userId,
            'email' => 'nullable|email|max:255|unique:users,email,' . $userId,
            'password' => 'nullable|string|min:6',
            'role_id' => 'nullable|exists:roles,id',
            'status' => 'nullable|boolean',
            'status_display' => 'nullable|boolean',
        ];
    }
}
