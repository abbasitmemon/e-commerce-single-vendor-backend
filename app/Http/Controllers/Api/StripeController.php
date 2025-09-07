<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StripeService;
use Illuminate\Http\Request;

class StripeController extends Controller
{
    public function success(StripeService $stripeService)
    {
        return $stripeService->success();
    }

    public function cancel(StripeService $stripeService)
    {
        return $stripeService->cancel();

    }
}
