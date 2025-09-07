<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Resources\DefaultResource;
use Illuminate\Http\Request;
use App\Services\AddressService;
class AddressController extends MainApiController
{
    public function countries(AddressService $addressService)
    {
        $countries = $addressService->countries();
        return $this->response->success(
            DefaultResource::collection($countries)
        );
    }

    public function states($country_id, AddressService $addressService)
    {
        $states = $addressService->states($country_id);
        return $this->response->success(
            DefaultResource::collection($states)
        );
    }

    public function cities($state_id, AddressService $addressService)
    {
        $cities = $addressService->cities($state_id);
        return $this->response->success(
            DefaultResource::collection($cities)
        );
    }
}
