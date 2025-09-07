<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\PaymentLog\PaymentLogResource;

use App\Models\PaymentLog;
use App\Services\CartService;
use App\Services\PaymentLogService;
use App\Services\StripeService;

class PaymentLogController extends MainApiController
{
    protected $paymentLogService;

    public function __construct(PaymentLogService $paymentLogService)
    {
        $this->paymentLogService = $paymentLogService;
        parent::__construct();
    }

    public function index()
    {
        $orders = $this->paymentLogService->index();
        return $this->response->success(
            PaymentLogResource::collection($orders)
        );
    }

    public function show(PaymentLog $paymentLog)
    {
        return $this->response->success(
            new PaymentLogResource($paymentLog)
        );
    }
}
