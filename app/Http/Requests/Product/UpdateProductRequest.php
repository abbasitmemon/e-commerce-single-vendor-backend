<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
            'title' => 'required',
            'amount' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1',
            'description' => 'required|string',
            'images' => 'sometimes|array|min:1',
            'images.*' => 'sometimes|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id'),
            ],
            'sub_category_id' => [
                'required',
                Rule::exists('sub_categories', 'id'),
            ],
        ];
    }
}
