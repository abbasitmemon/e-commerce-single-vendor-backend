<?php

namespace App\Services;

use App\Models\DeliveryCharge;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class DeliveryChargeService extends BaseService
{    
    public function index()
    {        
        $deliveryCharges = DeliveryCharge::when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('charges', 'like', '%' . request("search") . '%');
                    $q->orWhere('minimum_order_amount', 'like', '%' . request("search") . '%');
                });
            })->when(request()->filled('status') && request('status') != 2, function ($q) {
                $q->whereStatus(request('status'));
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $deliveryCharges;
    }

    public function store($request)
    {
        $deliveryCharge = new DeliveryCharge();
        $deliveryCharge->charges = $request->charges;
        $deliveryCharge->minimum_order_amount = $request->minimum_order_amount;
        // $deliveryCharge->status = $request->status;
        $deliveryCharge->save();
        return $deliveryCharge;
    }

    public function update($request, $id)
    {
        $deliveryCharge = DeliveryCharge::find($id);
        $deliveryCharge->charges = $request->charges;
        $deliveryCharge->minimum_order_amount = $request->minimum_order_amount;
        // $deliveryCharge->status = $request->status;
        $deliveryCharge->save();
        return $deliveryCharge;
    }
    
    public function deliveryChargeStatus($id)
    {
        $deliveryCharge = DeliveryCharge::find($id);
        $deliveryCharge->status = ($deliveryCharge->status == 'active') ? 'inactive' : 'active';
        $deliveryCharge->save();
        return $deliveryCharge;
    }

       public function show($id)
    {
        $deliveryCharge = DeliveryCharge::find($id);
        return $deliveryCharge;
    }
}
