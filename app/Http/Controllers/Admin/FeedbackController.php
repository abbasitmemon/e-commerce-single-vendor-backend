<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Resources\DefaultResource;
use App\Http\Controllers\MainApiController;
use App\Models\Feedback;

class FeedbackController extends MainApiController
{
    public function index(Request $request)
    {
        $feedbacks = Feedback::when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('name', 'like', '%' . request("search") . '%');
                    $q->orWhere('email', 'like', '%' . request("search") . '%');
                    $q->orWhere('subject', 'like', '%' . request("search") . '%');
                });
            })->when(request()->filled('from'), function($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);

        return $this->response->success(
            DefaultResource::collection($feedbacks)
        );
    }


    public function show(Feedback $feedback)
    {
        return $this->response->success(
            new DefaultResource($feedback)
        );
    }
    
}
