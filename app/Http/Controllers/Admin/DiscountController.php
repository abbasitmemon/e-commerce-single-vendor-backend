<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Discount\CreateDiscountRequest;
use App\Http\Requests\Discount\UpdateDiscountRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\Discount\DiscountResource;
use App\Models\Discount;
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
    public function store(CreateDiscountRequest $request)
    {
        $discount = $this->discountService->storeDiscount($request);
        return $this->response->success(
            new DiscountResource($discount)
        );
    }

    public function index()
    {
        $discounts = $this->discountService->discountIndex();
        return $this->response->success(
            DiscountResource::collection($discounts)
        );
    }

    public function update(UpdateDiscountRequest $request, Discount $discount)
    {
        $discount = $this->discountService->updateDiscount($request, $discount);
        return $this->response->success(
            new DiscountResource($discount)
        );
    }

    public function show(Discount $discount)
    {
        return $this->response->success(
            new DiscountResource($discount)
        );
    }

    public function status(Discount $discount)
    {
        $data = $this->discountService->discountStatus($discount->id);
        return $this->response->success(
            new DiscountResource($data)
        );
    }
}
