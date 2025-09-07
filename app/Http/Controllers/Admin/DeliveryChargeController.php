<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\DeliveryCharge\CreateDeliveryChargeRequest;
use App\Http\Requests\DeliveryCharge\UpdateDeliveryChargeRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\DeliveryCharge\DeliveryChargeResource;
use App\Models\DeliveryCharge;
use App\Services\DeliveryChargeService;
use Illuminate\Http\Request;

class DeliveryChargeController extends MainApiController
{
    protected $deliveryChargeService;
    public function __construct(DeliveryChargeService $deliveryChargeService)
    {
        $this->deliveryChargeService = $deliveryChargeService;
        parent::__construct();
    }

    public function index()
    {
        $deliveryCharges = $this->deliveryChargeService->index();
        return $this->response->success(
            DeliveryChargeResource::collection($deliveryCharges)
        );
    }

    public function store(CreateDeliveryChargeRequest $request)
    {
        $deliveryCharge = $this->deliveryChargeService->store($request);
        return $this->response->success(
            new DeliveryChargeResource($deliveryCharge)
        );
    }

    public function update(UpdateDeliveryChargeRequest $request,$id)
    {
        $deliveryCharge = $this->deliveryChargeService->update($request, $id);
        return $this->response->success(
            new DeliveryChargeResource($deliveryCharge)
        );
    }

    public function show($id)
    {
        $deliveryCharge = $this->deliveryChargeService->show($id);
        return $this->response->success(
            new DeliveryChargeResource($deliveryCharge)
        );
    }

    public function status($id)
    {
        $deliveryCharge = $this->deliveryChargeService->deliveryChargeStatus($id);
        return $this->response->success(
            new DeliveryChargeResource($deliveryCharge)
        );
    }
}
