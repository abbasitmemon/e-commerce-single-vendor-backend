<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UserProfileUpdateRequest extends FormRequest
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
            // 'first_name' => ['required', 'string'],
            // 'last_name' => ['required', 'string'],
            // 'phone' => ['required', 'string'],
            // 'dialing_code' => ['required', 'string'],
            // 'country_code' => ['required', 'string'],

            // 'position' => ['required', 'string'],
            // 'skill' => ['required'],
            // 'skill.*' => ['sometimes'],
            // 'about' => ['required', 'string'],
            // 'education' => ['required'],
            // 'education.*.title' => ['required', 'string'],
            // 'education.*.institute' => ['required', 'string'],
            // 'education.*.from' => ['required', 'string'],
            // 'education.*.to' => ['required', 'string'],
            // 'experience' => ['required'],
            // 'experience.*.title' => ['required', 'string'],
            // 'experience.*.institute' => ['required', 'string'],
            // 'experience.*.from' => ['required', 'string'],
            // 'experience.*.to' => ['required', 'string']
        ];
    }
}
