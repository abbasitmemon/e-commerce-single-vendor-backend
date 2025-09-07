<?php

namespace App\Services;

use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\DeliveryCharge;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderDetail;
use App\Models\OrderDiscount;
use App\Models\Product;
use App\Models\Store;
use App\Models\Category;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class OrderService extends BaseService
{
    protected $taxAmount = 5;
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->where('is_paid', 1)
            ->with(['details', 'details.product.ratings']) // eager load all ratings
            ->when(request()->filled('status') && request('status') !== 'all', function ($q) {
                $q->where('status', request('status'));
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);

        return $orders;
    }


    public function store($request, $stripeService, $cartService)
    {
        DB::beginTransaction();
        // $order = Order::find(38);
        $orderDetails = array();
        $orderDiscounts = array();
        $address = array();
        $cart = $cartService->checkCart();
        $deliveryCharges = $this->getDeliveryCharge($cart->price_after_discount);
        $totalAmount = collect($cart)->sum('total_price');
        $order = new Order();
        $order->total_price = $cart->price_after_discount + $deliveryCharges + $this->taxAmount;
        $order->total_quantity = $cart->cartItems->count();
        $order->delivery_charges = $deliveryCharges;
        $order->sales_tax = $this->taxAmount;
        $order->discount_price = $cart->total_discounted_amount;
        $order->status = Order::PENDING;
        $order->user_id = auth()->user()->id;
        $order->save();
        foreach ($cart->cartItems as $key => $value) {
            $orderDetails[$key]['price'] = $value['price'];
            $orderDetails[$key]['quantity'] = $value['quantity'];
            $orderDetails[$key]['product_id'] = $value['product_id'];
            $orderDetails[$key]['order_id'] = $order->id;
        }
        OrderDetail::insert($orderDetails);
        foreach ($cart->cartDiscounts as $key => $value) {
            $orderDiscounts[$key]['price'] = $cart->total_price * ($value->percentage / 100);
            $orderDiscounts[$key]['percentage'] = $value['percentage'];
            $orderDiscounts[$key]['discount_id'] = $value['id'];
            $orderDiscounts[$key]['order_id'] = $order->id;
        }
        OrderDiscount::insert($orderDiscounts);
        //Order shipping Address
        $shippingAddress = $request->shippingAddress;
        $shippingAddress['type'] = OrderAddress::SHIPPING_ADDRESS;
        $shippingAddress['order_id'] = $order->id;
        $address[0] = $shippingAddress;
        //Order Billing Address
        $billingAddress = $request->billingAddress;
        $billingAddress['type'] = OrderAddress::BILLING_ADDRESS;
        $billingAddress['order_id'] = $order->id;
        $address[1] = $billingAddress;
        //Order Contact Information
        $contactInfo = $request->contactInfo;
        $contactInfo['address'] = null;
        $contactInfo['country'] = null;
        $contactInfo['city'] = null;
        $contactInfo['state'] = null;
        $contactInfo['zip_code'] = null;
        $contactInfo['type'] = OrderAddress::CONTACT_INFORMATION;
        $contactInfo['order_id'] = $order->id;
        $address[2] = $contactInfo;
        OrderAddress::insert($address);
        $stripeCheckoutSession = $stripeService->createCheckoutSession($cart, auth()->user()->id, $order->id, $deliveryCharges, $this->taxAmount);
        DB::commit();
        return $stripeCheckoutSession;
    }

    public function reorder($id, $stripeService)
    {
        DB::beginTransaction();
        $order = $this->orderWithDetails($id);
        $orderDetails = $order->details;
        $address = $order->address;
        $orderDiscounts = $order->plainDiscounts;
        $newOrder = new Order();
        $newOrder->total_price = $order->total_price;
        $newOrder->total_quantity = $order->total_quantity;
        $newOrder->delivery_charges = $order->delivery_charges;
        $newOrder->sales_tax = $order->sales_tax;
        $newOrder->discount_price = $order->discount_price;
        $newOrder->status = Order::PENDING;
        $newOrder->user_id = auth()->user()->id;
        $newOrder->save();
        $newOrderDetails = $orderDetails->map(function ($detail) use ($newOrder) {
            return [
                'order_id' => $newOrder->id,
                'product_id' => $detail->product_id,
                'quantity' => $detail->quantity,
                'price' => $detail->price,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();
        OrderDetail::insert($newOrderDetails);
        $newOrderAddresses = $address->map(function ($addr) use ($newOrder) {
            return [
                'order_id' => $newOrder->id,
                'first_name' => $addr->first_name,
                'last_name' => $addr->last_name,
                'email' => $addr->email,
                'phone' => $addr->phone,
                'country_code' => $addr->country_code,
                'dialing_code' => $addr->dialing_code,
                'address' => $addr->address,
                'country' => $addr->country,
                'state' => $addr->state,
                'city' => $addr->city,
                'zip_code' => $addr->zip_code,
                'type' => $addr->type,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();
        OrderAddress::insert($newOrderAddresses);
        $newOrderDiscounts = $orderDiscounts->map(function ($discount) use ($newOrder) {
            return [
                'order_id' => $newOrder->id,
                'price' => $discount->price,
                'percentage' => $discount->percentage,
                'discount_id' => $discount->discount_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();
        OrderDiscount::insert($newOrderDiscounts);
        $stripeCheckoutSession = $stripeService->createCheckoutSessionforReorder(auth()->user()->id, $order->id, $order->total_price);
        DB::commit();
        return $stripeCheckoutSession;
    }

    public function orderWithDetails($id)
    {
        $order = Order::where('id', $id)->with('details', 'address', 'plainDiscounts')->first();
        return $order;
    }

    /**
     * Get the delivery charge based on the price after discount.
     *
     * @param float $priceAfterDiscount
     * @return float
     */
    private function getDeliveryCharge(float $priceAfterDiscount): float
    {
        // dd($priceAfterDiscount);
        // Query delivery charges table to get the charge
        // You can apply your own logic for fetching the correct charge.
        $deliveryCharge = DeliveryCharge::where(function ($query) use ($priceAfterDiscount) {
            // Example condition: If the price after discount is greater than the minimum order amount, apply charge
            $query->where('minimum_order_amount', '<=', $priceAfterDiscount);
        })
            ->where('status', 'active')  // Ensure active status
            ->first();

        return $deliveryCharge ? $deliveryCharge->charges : 0.00;  // Return the charge, or 0 if no charge applies
    }


    public function show($id)
    {
        $order = Order::where('id', $id)
            ->with(['details', 'details.product.ratings']) // eager load all ratings
            ->first();
        return $order;
    }

    public function adminIndex()
    {
        $orders = Order::when(request()->filled('status'), function ($q) {
            $q->where('status', request("status"));
        })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $orders;
    }

    public function userOrders($userId)
    {
        $orders = Order::where('user_id', $userId)
            ->where('is_paid', 1)
            ->when(request()->filled('status') && request('status') !== 'all', function ($q) {
                $q->where('status', request('status'));
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $orders;
    }
}
