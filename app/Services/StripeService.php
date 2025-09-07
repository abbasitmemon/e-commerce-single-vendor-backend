<?php


namespace App\Services;

use App\Models\Order;
use App\Models\PaymentLog;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use App\Notifications\SendAdminNotification;
use App\Notifications\SendConfirmShipmentNotificationToGuestUser;
use Illuminate\Support\Facades\Notification;
use Stripe\Stripe;
use Illuminate\Support\Facades\Cache;


class StripeService
{
    protected $stripe;
    protected $cartService;

    public function __construct()
    {
        $this->stripe = new \Stripe\StripeClient(config('stripe.secret_key'));
        $this->cartService = new CartService();
    }

    public function createCustomer($name, $email)
    {
        return $this->stripe->customers->create([
            'name' => $name,
            'email' => $email,
        ]);
    }

    public function createCheckoutSession($cart, $user_id, $order_id, $shipmentPrice, $taxAmount)
    {
        $session = $this->stripe->checkout->sessions->create([
            'payment_method_types' => ['card'],
            'metadata' => [
                'service_message' => json_encode([
                    "user_id" => $user_id,
                    "order_id" => $order_id,
                ])
            ],
            'line_items' => [
                [
                    'quantity' => 1,
                    'price_data' => [
                        'unit_amount' => (((int) ($cart->price_after_discount + $shipmentPrice + $taxAmount) * 100)),
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => "Total = $ $cart->total_price,  Tax = $ $taxAmount, Shipping = $ $shipmentPrice,  Discount = $ $cart->total_discounted_amount",
                            'images' => ['https://files.stripe.com/links/MDB8YWNjdF8xS2Vld2tLY2lOUHR6b1RpfGZsX3Rlc3RfYkZzRkM5UkxYMTFRUHFTQ21mNWM2ZFQx00GF3YS6op'],
                        ]
                    ]
                ]
            ],
            'mode' => 'payment',
            'success_url' => route('checkout.success'),
            'cancel_url' => route('checkout.cancel'),
        ]);
        Cache::set('stripe_checkout_id', $session->id);
        return $session;
    }

    public function createCheckoutSessionforReorder($user_id, $order_id, $total)
    {
        $session = $this->stripe->checkout->sessions->create([
            'payment_method_types' => ['card'],
            'metadata' => [
                'service_message' => json_encode([
                    "user_id" => $user_id,
                    "order_id" => $order_id,
                ])
            ],
            'line_items' => [
                [
                    'quantity' => 1,
                    'price_data' => [
                        'unit_amount' => (((int) ($total) * 100)),
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => "Total = $total",
                            'images' => ['https://files.stripe.com/links/MDB8YWNjdF8xS2Vld2tLY2lOUHR6b1RpfGZsX3Rlc3RfYkZzRkM5UkxYMTFRUHFTQ21mNWM2ZFQx00GF3YS6op'],
                        ]
                    ]
                ]
            ],
            'mode' => 'payment',
            'success_url' => route('checkout.success'),
            'cancel_url' => route('checkout.cancel'),
        ]);
        Cache::set('stripe_checkout_id', $session->id);
        return $session;
    }


    public function success()
    {
        if (Cache::has('stripe_checkout_id')) {
            $stripe_checkout_id = Cache::get('stripe_checkout_id');
            $intenet_response = $this->stripe->checkout->sessions->retrieve($stripe_checkout_id, []);
            $service_message = json_decode($intenet_response->metadata->service_message);
            $user = User::find($service_message->user_id);
            if ($intenet_response->payment_status == "paid") {
                $order = Order::find($service_message->order_id);
                Cache::forget('stripe_checkout_id');
                $paymentLog = new PaymentLog();
                $paymentLog->paymentable_type = "App\Models\Order";
                $paymentLog->paymentable_id = $service_message->order_id;
                $paymentLog->stripe_checkout_id = $stripe_checkout_id;
                $paymentLog->currency = "usd";
                $paymentLog->amount = $order->total_price - $order->discount_price;
                $paymentLog->user_id = $user->id;
                $paymentLog->save();
                $order->is_paid = 1;
                // $order->status = Order::ACCEPTED;
                $order->save();
                //Update Product Quantity
                $productQuantities = $order->details->pluck('quantity', 'product_id')->toArray();
                $productIds = array_keys($productQuantities);
                $updateQuery = '';
                foreach ($productQuantities as $productId => $quantity) {
                    $updateQuery .= "WHEN id = $productId THEN quantity - $quantity ";
                }
                $updateQuery .= 'ELSE quantity END';
                Product::whereIn('id', $productIds)->update([
                    'quantity' => \DB::raw("CASE $updateQuery")
                ]);
                $title = $user->first_name . " " . $user->last_name . " created order !";
                $body = $user->id;
                $data = [
                    "user_id" => $user->id,
                    "title" => $user->first_name . " " . $user->last_name . " created order !",
                    "body" => $user->id,
                ];
                $this->cartService->deleteCartByUserId($user->id);
                sendNotificationToAdmin($title, $body, $data);
                $token = $user->device_token;
                // Check if there are any tokens
                // if (empty($tokens)) {
                //     \Log::info("No device tokens found for user ID: $user->id.");
                //     return; // Exit if no tokens found
                // }
                if ($token) {
                    $firebaseService = new FirebaseService();
                    $firebaseService->sendNotification($token, "Payment Successful", "Order Has Been Placed Successfully.\nYour Order ID is # $order->id");
                }
                return view('front.payment-response', [
                    'status' => 'success',
                    'title' => 'Payment Successfull!',
                    'message' => 'Payment Successfull !',
                ]);

            }
            return view('front.payment-response', [
                'status' => 'danger',
                'title' => 'Error!',
                'message' => 'Something went wrong.'
            ]);
        }
    }

    public function cancel()
    {
        return view('front.payment-response', [
            'status' => 'danger',
            'title' => 'Payment Failed!',
            'message' => 'Something went wrong.'
        ]);
    }

}
