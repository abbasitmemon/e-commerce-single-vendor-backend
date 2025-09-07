<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\User\LoginRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\AdminService;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\DefaultResource;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\VerifyActivationCodeRequest;
use App\Http\Requests\Password\{ResetPassword, SetNewPasswordRequest, ChangePasswordRequest};
use App\Http\Requests\UpdateAdminProfileRequest;
use App\Http\Resources\Admin\UserListingResource;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends MainApiController
{
    private $adminService;

    public function __construct(AdminService $adminService)
    {
        parent::__construct();
        $this->adminService = $adminService;
    }


    public function update(UpdateAdminProfileRequest $request)
    {
        dd("d");
        auth()->user()->first_name = $request->first_name;
        auth()->user()->last_name = $request->last_name;
        auth()->user()->phone = $request->phone_number;
        if ($request->has('avatar')) {
            $saveFile = saveFile($request->avatar, User::IMAGES_DIRECTORY, 'local');
            auth()->user()->image = $saveFile['fileName'];
        }
        auth()->user()->save();
        return $this->response->success(
            new DefaultResource(['message' => 'Password changed successfully!', 'data' => new UserListingResource(auth()->user())])
        );
        // return response()->json(['status' => true, 'message' => 'Profile Updated Successfully', 'data' => auth()->user()]);
    }


    public function updatePassword(ChangePasswordRequest $request)
    {
        $user = $this->adminService->updatePassword($request, auth()->user()->id);

        return $this->response->success(
            new DefaultResource(['message' => 'Password changed successfully!'])
        );
    }



    public function login(LoginRequest $request)
    {
        $data = $this->adminService->checkLogin($request, 'admin');
        return $this->response->success(
            new DefaultResource($data)
        );
    }

    public function reset(ResetPassword $request)
    {
        $response = $this->adminService->reset($request);
        if ($response) {
            return $this->response->success(
                new DefaultResource(['message' => 'We have sent you a verification code!'])
            );
        }
    }

    public function setPassword(SetNewPasswordRequest $request)
    {
        $data = $this->adminService->verifyAndUpdatePassword($request);
        return $this->response->success(
            new DefaultResource($data)
        );
    }

    public function verifyCode(VerifyActivationCodeRequest $request)
    {
        return $this->response->success(
            new DefaultResource(['message' => 'Code verified!'])
        );
    }

    public function sendVerificationCode(ResetPassword $request)
    {

        $user = $this->adminService->getUserByEmail($request->email);
        $this->adminService->sendAccountVerification($user);
        return $this->response->success(
            new DefaultResource(['message' => 'We have sent you a verification code!'])
        );
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();
        return $this->response->success(
            new DefaultResource(['message' => 'Logout Successful!'])
        );
    }

    public function profile(Request $request)
    {

        $admin = auth()->guard()->user();
        return $this->response->success(
            new DefaultResource($admin)
        );
    }

    public function dashboardStats(Request $request)
    {

        $monthlyTrend = User::selectRaw('COUNT(id) as count')->whereRaw("created_at LIKE '" . date('Y-m') . "%'")->where('type', 'user')->first();
        $totalUsers = User::where('type', 'user')->count();
        $monthlyTrend = (isset($monthlyTrend->count) && $monthlyTrend->count > 0 ? round((($monthlyTrend->count / $totalUsers) * 100), 2) : 0);
        $monthlyTrendApplication = User::selectRaw('COUNT(id) as count')->whereRaw("created_at LIKE '" . date('Y-m') . "%'")->first();
        $totalApplications = User::count();
        $monthlyTrendApplication = (isset($monthlyTrendApplication->count) && $monthlyTrendApplication->count > 0 ? round((($monthlyTrendApplication->count / $totalApplications) * 100), 2) : 0);

        $data = [
            'status' => true,
            'total_users' => $totalUsers,
            'user_trend' => $monthlyTrend,
            'total_application' => $totalApplications,
            'application_trend' => $monthlyTrendApplication
        ];
        return $this->response->success(
            new DefaultResource(['data' => $data])
        );
    }

    public function chartData(Request $request)
    {
        $data = User::select(
            DB::raw("(COUNT(*)) as count"),
            DB::raw("MONTHNAME(created_at) as month_name")
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month_name')
            ->get();
        $months = $records = [];
        foreach ($data as $dt) {
            $months[] = $dt['month_name'];
            $records[] = $dt['count'];
        }


        return response()->json(['status' => true, 'data' => $data, 'months' => $months, 'records' => $records]);
    }

    public function filterChartData(Request $request)
    {

        $filter = request()->input('filter');
        $dataQuery = User::select(
            DB::raw("(COUNT(*)) as count"),
            DB::raw("MONTHNAME(created_at) as month_name")
        )
            ->groupBy('month_name');

        if ($filter == "Y") {
            $data = $dataQuery->whereYear('created_at', date('Y'))->get();
        } elseif ($filter == "M") {
            $data = $dataQuery->whereMonth('created_at', date('m'))->get();
        } elseif ($filter == "Q") {
            $data = $dataQuery->whereBetween('created_at', [Carbon::now()->subMonths(3), Carbon::now()->endOfMonth()])->get();
        }

        $months = $records = [];
        foreach ($data as $dt) {
            $months[] = $dt['month_name'];
            $records[] = $dt['count'];
        }


        return response()->json(['status' => true, 'data' => $data, 'months' => $months, 'records' => $records]);
    }


}
