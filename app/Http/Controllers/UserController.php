<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Services\UserService;
use Illuminate\Http\Response;

class UserController extends Controller
{

    public function __construct(private readonly UserService $userService)
    {

    }

    public function findAll()
    {
        $userResource = $this->userService->findAllUsers();
        return response()->json($userResource, Response::HTTP_OK);
    }

    public function findById(int $id)
    {
        $userResource = $this->userService->findUserById($id);
        return response()->json($userResource, Response::HTTP_OK);
    }

    public function findByEmail(string $email)
    {
        $userResource = $this->userService->findUserByEmail($email);
        return response()->json($userResource);
    }

    public function registerUser(UserRegisterRequest $request)
    {
        $userResource = $this->userService->createUser($request);
        return response()->json($userResource, 201);
    }

    public function changePassword(int $id, ChangePasswordRequest $request)
    {
        $this->userService->changePassword($id, $request);
        return response()->json([
            "success" => "Password changed successfully!!"
        ]);
    }

    public function updateUser(int $id, UserUpdateRequest $request)
    {
        $userResource = $this->userService->updateUser($id, $request);
        return response()->json($userResource);
    }

    //    Action-based update

    public function deleteUser(int $id)
    {
        $this->userService->deleteUser($id);
        return response()->json(status: 204);
    }

}
