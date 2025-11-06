<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize() { return backpack_auth()->check(); }
    public function rules()
    {
        $allowedRoles = backpack_user()->isSuperAdmin() ? ['student', 'admin', 'superadmin'] : ['student'];
        // Ensure 'ignore' uses the UUID correctly
        return [
            'name' => 'required|min:2|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->id)],
            'password' => 'sometimes|nullable|min:6',
            'role' => ['required', Rule::in($allowedRoles)],
            'student_id_number' => ['nullable', 'string', 'size:9', Rule::unique('users', 'student_id_number')->ignore($this->id)],
        ];
    }
}