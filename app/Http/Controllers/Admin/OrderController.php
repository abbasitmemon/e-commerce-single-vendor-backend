<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\Order\UserOrderResource;
use App\Http\Resources\Order\OrderResource;

use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\StripeService;

class OrderController extends MainApiController
{
    protected $orderService;
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
        parent::__construct();
    }

    public function index()
    {

        $orders = $this->orderService->adminIndex();
        return $this->response->success(
            OrderResource::collection($orders)
        );
    }

    public function show(Order $order)
    {
        return $this->response->success(
            new OrderResource($order)
        );
    }
}
