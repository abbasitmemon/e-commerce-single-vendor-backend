<?php

namespace App\Http\Requests\Discount;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateDiscountRequest extends FormRequest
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
            'percentage' => 'required|integer|min:1|max:100',
            // 'code' => 'required|string|max:50',
            'minimum_order_amount' => 'required|integer|min:1',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|string|in:active,inactive',
        ];
    }

    public function messages (): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name must not exceed 255 characters.',
            
            'percentage.required' => 'The percentage field is required.',
            'percentage.integer' => 'The percentage must be an integer.',
            'percentage.min' => 'The percentage must be at least 1.',
            'percentage.max' => 'The percentage must not exceed 100.',
            
            // 'code.required' => 'The code field is required.',
            // 'code.string' => 'The code must be a string.',
            // 'code.max' => 'The code must not exceed 50 characters.',
            
            'minimum_order_amount.required' => 'The minimum order amount field is required.',
            'minimum_order_amount.integer' => 'The minimum order amount must be an integer.',
            'minimum_order_amount.min' => 'The minimum order amount must be at least 1.',
            
            'start_date.required' => 'The start date field is required.',
            'start_date.date' => 'The start date must be a valid date.',
            'start_date.after_or_equal' => 'The start date must be today or later.',
            
            'end_date.required' => 'The end date field is required.',
            'end_date.date' => 'The end date must be a valid date.',
            'end_date.after_or_equal' => 'The end date must be after or equal to the start date.',
            
            'status.required' => 'The status field is required.',
            'status.string' => 'The status must be a string.',
            'status.in' => 'The status must be either active or inactive.',
        ];
    }
}
