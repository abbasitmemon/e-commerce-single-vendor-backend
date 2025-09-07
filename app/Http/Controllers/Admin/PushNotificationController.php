<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\AdminService;
use App\Http\Resources\DefaultResource;
use App\Http\Controllers\MainApiController;

class PushNotificationController extends MainApiController
{
    private $adminService;

    public function __construct(AdminService $adminService)
    {
        parent::__construct();
        $this->adminService = $adminService;
    }


    public function send(Request $request)
    {
        // Send Push notification Here

        // $users = User::all();
        // foreach($users as $user) {
        //     $user->notify(new SendPushNotification($request->message));
        // }

        return $this->response->success(
            new DefaultResource(['message' => 'Push notification sent succussfully'])        
        );        
    }

}
