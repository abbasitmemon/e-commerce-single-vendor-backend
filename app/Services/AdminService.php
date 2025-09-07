<?php


namespace App\Services;

use Hash;
use App\Models\User;
use HelperConstants;
use App\Services\Common\UserService;


class AdminService extends UserService
{

    public function __construct()
    {
        $this->model = new User;
    }
    
}