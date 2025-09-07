<?php

namespace App\Http\Requests\Cart;

use App\Models\Discount;
use App\Services\CartService;
use App\Services\DiscountService;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplyDiscountRequest extends FormRequest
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
            'code' => [
                'required',
                Rule::exists('discounts', 'code'),
            ],
        ];
    }

    /**
     * Customize the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        // $validator->after(function ($validator) {
        //     $discountId = $this->input('discount_id');
        //     $cart = $this->cartService->checkCart();
        //     $discount = Discount::find($discountId);
        //     if (!$discount) {
        //         return;
        //     }
        //     $checkDiscountApplied = $this->discountService->checkDiscountApplied($cart->id, $discount->id);
        //     if ($checkDiscountApplied) {
        //         $validator->errors()->add('discount_id', 'Discount already applied.');
        //         return;
        //     }

        //     if (!$discount) {
        //         $validator->errors()->add('discount_id', 'Invalid discount.');
        //         return;
        //     }

        //     // Check if the discount is active
        //     if ($discount->status !== 'active') {
        //         $validator->errors()->add('discount_id', 'Discount is not active.');
        //     }

        //     // Check if the current date is within the discount period
        //     $currentDate = Carbon::now();
        //     if ($currentDate->lt($discount->start_date) || $currentDate->gt($discount->end_date)) {
        //         $validator->errors()->add('discount_id', 'Discount is not within the valid period.');
        //     }

        //     // Check if the total price meets the minimum order amount requirement
        //     $totalPrice = collect($cart->cartItems)->sum('total_price') * (($cart->cartItems ?? collect())->count()); // Replace with your method to calculate total price
        //     if ($totalPrice < $discount->minimum_order_amount) {
        //         $validator->errors()->add('discount_id', 'Total price is below the minimum order amount.');
        //     }
        // });
    }
}
