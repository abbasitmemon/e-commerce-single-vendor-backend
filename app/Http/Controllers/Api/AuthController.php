<?php

namespace App\Http\Controllers\Api;


use App\Http\Requests\User\DeleteUserRequest;
use App\Http\Requests\User\LoginRequest;
use App\Http\Resources\Admin\UserListingResource;
use App\Services\ChatService;
use DB;
use Illuminate\Http\Request;
use App\Http\Resources\DefaultResource;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\VerifyActivationCodeRequest;
use App\Http\Requests\Password\{ResetPassword, SetNewPasswordRequest, ChangePasswordRequest};
use App\Http\Requests\User\UserProfileUpdateRequest;
use App\Http\Requests\User\UserRegisterRequest;
use App\Http\Requests\User\UserSetPasswordRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Services\Common\UserService;

class AuthController extends MainApiController
{
    private $userService;

    public function __construct(UserService $userService)
    {
        parent::__construct();
        $this->userService = $userService;
    }


    public function update(UserProfileUpdateRequest $request)
    {
        $user = auth()->user();  // Retrieve the authenticated user

        // Conditionally update each field only if it is present in the request
        if ($request->has('first_name')) {
            $user->first_name = $request->first_name;
        }
        if ($request->has('last_name')) {
            $user->last_name = $request->last_name;
        }
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }
        if ($request->has('dialing_code')) {
            $user->dialing_code = $request->dialing_code;
        }
        if ($request->has('country_code')) {
            $user->country_code = $request->country_code;
        }
        // Uncomment and use the following lines if needed for other fields
        // if ($request->has('gender')) {
        //     $user->gender = $request->gender;
        // }
        // if ($request->has('dob')) {
        //     $user->dob = $request->dob;
        // }
        // if ($request->has('about')) {
        //     $user->about = $request->about;
        // }
        // if ($request->has('position')) {
        //     $user->position = $request->position;
        // }

        // Handle image upload if provided
        if ($request->has('image')) {
            // Assuming saveFile is a helper function that returns an array with 'fileName'
            $saveFile = saveFile($request->image, User::IMAGES_DIRECTORY, 'local');
            $user->image = $saveFile['fileName'];
        }

        // Save the updated user
        $user->save();

        // Return a successful response with the updated user data
        return response()->json(['status' => true, 'message' => 'Profile Updated Successfully', 'data' => $user]);
    }


    public function updatePassword(ChangePasswordRequest $request)
    {
        $user = $this->userService->updatePassword($request, auth()->user()->id);

        return $this->response->success(
            new DefaultResource(['message' => 'Password changed successfully!'])
        );
    }

    public function signup(UserRegisterRequest $request, UserService $userService, ChatService $chatService)
    {
        $data = $userService->create($request, $chatService);
        return $this->response->success(
            $data
        );
    }

    public function login(LoginRequest $request)
    {
        $data = $this->userService->checkLogin($request, 'user');
        return $this->response->success(
            $data
        );
    }

    public function deleteUser(DeleteUserRequest $request)
    {
        $data = $this->userService->deleteUser($request);
        return response()->json(['status' => true, 'message' => $data]);
    }

    public function reset(ResetPassword $request)
    {
        $this->userService->reset($request);
        return response()->json(['status' => true, 'message' => 'Code send to email']);
    }

    public function setPassword(UserSetPasswordRequest $request)
    {
        $this->userService->verifyAndUpdatePassword($request);
        return response()->json(['status' => true, 'message' => 'Password Changed']);
    }

    public function verifyCode(VerifyActivationCodeRequest $request)
    {
        return response()->json(['success' => true, 'message' => 'Code verified']);
    }

    public function sendVerificationCode(ResetPassword $request)
    {

        $user = $this->userService->getUserByEmail($request->email);
        $this->userService->sendAccountVerification($user);

    }

    public function logout(Request $request)
    {

        $user = Auth::user();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();
        return response()->json(['status' => true, 'message' => 'Logout Successful']);
    }

    public function profile(Request $request)
    {

        $user = auth()->guard()->user(); //->load(['education', 'skills', 'experience']);
        return $this->response->success(
            new DefaultResource(['data' => $user])
        );
    }

    public function deleteAccount(Request $request)
    {
        DB::beginTransaction();
        $user = auth()->guard()->user();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();
        User::find($user->id)->delete();
        DB::commit();
        return response()->json(['status' => true, 'message' => 'Account deleted']);
    }

    public function userProfile(Request $request, User $user)
    {
        return $this->response->success(
            new DefaultResource(['data' => $user])
        );
    }


}
