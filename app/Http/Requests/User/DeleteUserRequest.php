<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class DeleteUserRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],  // Ensure 'name' is required, a string, and has a maximum length of 255 characters
            'email' => ['required', 'email', 'max:255'],  // Ensure 'email' is required, is a valid email, unique in 'users' table
            'password' => ['required', 'string'],  // Ensure 'password' is required, is a string, and has a minimum length of 8 characters
            'reason' => ['required', 'string', 'in:privacy,technical,alternative,appnotuseful,other'],  // Ensure 'reason' is required and one of the predefined options
            'customReason' => ['nullable', 'string', 'max:255'],  // 'customReason' is optional and can be a string, with a max length of 255 characters
        ];
    }
}
