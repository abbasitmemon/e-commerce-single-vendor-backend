<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\PaymentLog;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class PaymentLogService extends BaseService
{
    public function index()
    {
        $paymentLogService = PaymentLog::when(request()->filled('status'), function ($q) {
                $q->where('status', request("status"));
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $paymentLogService;
    }
}
