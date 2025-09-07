<?php

namespace App\Http\Requests\Password;

use App\Rules\ValidUserPasswordRule;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'old_password' => ['required',  new ValidUserPasswordRule()],
            'password' => ['confirmed', 'min:8'],
        ];
    }
}
