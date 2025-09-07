<?php

namespace App\Services;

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
class StoreService extends BaseService
{

    public function index()
    {
        $stores = Store::where('status', Store::ACTIVE)
            ->when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('name', 'like', '%' . request("search") . '%');
                });
            })
            ->when(request()->filled('category_id'), function ($q) {
                $q->where(function ($q) {
                    $q->where('store_category_id', request("category_id"));
                });
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $stores;
    }

    public function checkStoreExists()
    {
        $store = Store::where('user_id', auth()->user()->id)->where('status', Store::ACTIVE)->first();
        return $store;
    }

    public function checkStoreActive($store_id)
    {
        $store = Store::where('id', $store_id)->where('status', Store::ACTIVE)->first();
        return $store;
    }

    public function checkIfStoreBlocked($store_id)
    {
        $store = Store::where('id', $store_id)->where('is_blocked', 1)->first();
        return $store;
    }

    public function userStores()
    {
        $stores = Store::where('user_id', auth()->user()->id)
            ->when(request()->filled('status'), function ($q) {
                $q->whereStatus(request('status'));
            })
            ->when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('name', 'like', '%' . request("search") . '%');
                });
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->when(request()->filled('sort'), function ($q) {
                $q->where('status', '=', request('sort'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $stores;
    }


    public function show($id)
    {
        $store = Store::where('id', $id)->first();
        return $store;
    }

    public function store($request)
    {
        DB::beginTransaction();
        $store = new Store();
        $store->name = $request->name;
        $store->description = $request->description;
        $store->store_category_id = $request->store_category_id;
        $store->user_id = auth()->user()->id;
        $store->save();
        if ($request->hasFile('image')) {
            storeImage($request, 'image', Store::IMAGES_DIRECTORY, $store);
        }
        DB::commit();
        return $store;
    }

    public function update($request, $store)
    {
        DB::beginTransaction();
        $store->name = $request->name;
        $store->description = $request->description;
        $store->store_category_id = $request->store_category_id;
        $store->save();
        if ($request->hasFile('image')) {
            storeImage($request, 'image', Store::IMAGES_DIRECTORY, $store);
        }
        DB::commit();
        return $store;
    }


    public function ChangeStatus($id, $status)
    {
        $store = Store::find($id);
        $store->status = $status;
        $store->save();
        return $store;
    }
}
