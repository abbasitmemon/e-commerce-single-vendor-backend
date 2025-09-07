<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\Order\OrderWithOwnRatingResource;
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
    public function store(CreateOrderRequest $request, StripeService $stripeService, CartService $cartService)
    {
        $stripeCheckoutSession = $this->orderService->store($request, $stripeService, $cartService);
        return $this->response->success(
            new DefaultResource($stripeCheckoutSession)
        );
    }

    public function reorder($id, StripeService $stripeService)
    {
        $stripeCheckoutSession = $this->orderService->reorder($id, $stripeService);
        return $this->response->success(
            new DefaultResource($stripeCheckoutSession)
        );

    }

    public function index()
    {

        $orders = $this->orderService->index();
        return $this->response->success(
            OrderWithOwnRatingResource::collection($orders)
        );
    }

    public function show($id)
    {
        $order = $this->orderService->show($id);
        return $this->response->success(
            new OrderWithOwnRatingResource($order)
        );
    }
}
