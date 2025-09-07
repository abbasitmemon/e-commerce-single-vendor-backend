<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateStoreRequest extends FormRequest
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
            'name' => 'required|unique:store_categories,name',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'store_category_id' => [
                'required',
                Rule::exists('store_categories', 'id'),
            ],
            'description' => 'required|string'
        ];
    }
}
