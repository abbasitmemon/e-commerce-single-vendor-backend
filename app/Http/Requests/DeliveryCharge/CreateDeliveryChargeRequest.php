<?php

namespace App\Http\Requests\DeliveryCharge;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateDeliveryChargeRequest extends FormRequest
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
            'charges' => 'required|integer|min:1',
            'minimum_order_amount' => 'required|integer|min:1',
            // 'status' => 'required|string|in:active,inactive',
        ];
    }

    public function messages (): array
    {
        return [                    
            'charges.required' => 'The charges field is required.',
            'charges.integer' => 'The charges must be an integer.',
            'charges.min' => 'The charges must be at least 1.',

            'minimum_order_amount.required' => 'The minimum order amount field is required.',
            'minimum_order_amount.integer' => 'The minimum order amount must be an integer.',
            'minimum_order_amount.min' => 'The minimum order amount must be at least 1.',
                        
            // 'status.required' => 'The status field is required.',
            // 'status.string' => 'The status must be a string.',
            // 'status.in' => 'The status must be either active or inactive.',
        ];
    }
}
