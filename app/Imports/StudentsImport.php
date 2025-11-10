<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new User([
            'name'              => $row['name'],
            'email'             => $row['email'],
            // Map Excel 'student_id' column to DB 'student_id_number'
            'student_id_number' => $row['student_id'],
            // Set password to the student ID.
            // The User model's mutator will automatically hash this if you added it.
            // If NOT using a mutator, use: 'password' => Hash::make($row['student_id']),
            'password'          => Hash::make($row['student_id']),
            'role'              => 'student',
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2',
            'email' => 'required|email|unique:users,email',
            // Ensure student_id is unique in the users table
            'student_id' => 'required|unique:users,student_id_number',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'student_id.required' => 'The student_id column is required.',
            'student_id.unique' => 'A student with this ID already exists.',
            'email.unique' => 'A user with this email already exists.',
        ];
    }
}