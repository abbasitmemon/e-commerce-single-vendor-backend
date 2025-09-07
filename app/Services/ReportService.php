<?php

namespace App\Services;

use App\Models\Report;
use App\Models\Category;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class ReportService extends BaseService
{
    public function index()
    {
        $query = Category::with('image')->orderBy('id', 'desc');
        // Output the SQL query
        // dd($query->toSql());

        // Paginate the results
        $storeCategories = $query->paginate($this->pagination);
        return $storeCategories;
    }

    public function show($id)
    {
        $user = User::where('id', $id)->first();
        return $user;
    }

    public function store($request)
    {
        $report = new Report();
        $report->reportable_type = $request->reportable_type;
        $report->reportable_id = $request->reportable_id;
        $report->reason = $request->reason;
        $report->user_id = auth()->user()->id;
        $report->save();
        return $report;
    }


    public function accountStatus($userId)
    {
        $user = User::find($userId);
        $user->status = ($user->status == 1) ? 0 : 1;
        $user->save();
        return $user;
    }
}
