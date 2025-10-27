<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function findAll()
    {
        return response()->json(UserResource::collection(User::all()));
    }

    public function findById(int $id)
    {
        $user = User::find($id);
        if (!$user) {
            return new Response(content: [
                "error" => "User not found"
            ], status: 404);
        }
        return response()->json(new UserResource($user));
    }

    public function findByEmail(string $email)
    {
        $user = User::where('email', $email)->first();
        if (!$user) {
            return new Response(content: [
                "error" => "User not found"
            ], status: 404);
        }
        return response()->json(new UserResource($user));
    }

    public function registerUser(UserRegisterRequest $request)
    {
        $validatedData = $request->validated();
        $user = User::create([
            "first_name" => $validatedData["first_name"],
            "last_name" => $validatedData["last_name"],
            "email" => $validatedData["email"],
            "password" => Hash::make($validatedData["password"]),
        ]);
        return response()->json(new UserResource($user), 201);
    }

    public function updateUser(UserUpdateRequest $request, int $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                "error" => "User not found"
            ], status: 404);
        }
        $validatedData = $request->validated();
//        $user->first_name = $validatedData["first_name"];
//        $user->last_name = $validatedData["last_name"];
        $user->update([...$validatedData]);
        $user->save();
        return response()->json(new UserResource($user));
    }

    //    Action-based update

    public function changePassword(ChangePasswordRequest $request, int $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                "error" => "User not found"
            ], status: 404);
        }
        $validatedData = $request->validated();
//        password has to be rehashed

        if (!Hash::check($validatedData["oldPassword"], $user->password)) {
            return new Response(content: [
                "error" => "Unauthorized"
            ], status: 401);
        }
        $user->password = Hash::make($validatedData["newPassword"]);
        $user->save();
        return response()->json([
            "success" => "Password changed successfully!!"
        ]);
    }

    public function deleteUser(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                "error" => "User not found"
            ], 404);
        }
        $user->delete();
        return new Response(status: 204);
    }

}
