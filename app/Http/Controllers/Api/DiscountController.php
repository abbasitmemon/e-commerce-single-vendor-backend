<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Resources\Discount\DiscountResource;
use App\Services\DiscountService;
use Illuminate\Http\Request;

class DiscountController extends MainApiController
{
    protected $discountService;
    public function __construct(DiscountService $discountService)
    {
        $this->discountService = $discountService;
        parent::__construct();
    }

    public function index()
    {
        $discounts = $this->discountService->discountsForUser();
        return $this->response->success(
            DiscountResource::collection($discounts)
        );
    }
}
