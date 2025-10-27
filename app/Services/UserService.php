<?php

namespace App\Services;

use App\Exceptions\UserNotFoundException;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class UserService
{
    public function findAllUsers()
    {
        return UserResource::collection(User::all());
    }

    public function findUserById(int $userId): UserResource
    {
        $user = User::find($userId);
        if (is_null($user)) {
            throw new UserNotFoundException(message: 'User not found');
        }
        return new UserResource(User::find($userId));
    }

    public function findUserByEmail(string $email): UserResource
    {
        $user = User::where('email', $email)->first();
        if (is_null($user)) {
            throw new UserNotFoundException(message: 'User not found');
        }
        return new UserResource($user);
    }

    public function createUser(UserRegisterRequest $request): UserResource
    {
        $validatedData = $request->validated();
        $user = User::create([
            "first_name" => $validatedData["first_name"],
            "last_name" => $validatedData["last_name"],
            "email" => $validatedData["email"],
            "password" => Hash::make($validatedData["password"]),
        ]);
        return new UserResource($user);
    }

//    action based update

    public function changePassword(int $userId, ChangePasswordRequest $request): void
    {
        $user = User::find($userId);
        if (is_null($user)) {
            throw new UserNotFoundException(message: 'User not found');
        }
        $validatedData = $request->validated();
        if (!Hash::check($validatedData["oldPassword"], $user->password)) {
            throw new UnauthorizedHttpException("");
        }
        $user->password = Hash::make($validatedData["newPassword"]);
        $user->save();
    }

    public function updateUser(int $userId, UserUpdateRequest $request): UserResource
    {
        $user = User::find($userId);
        if (is_null($user)) {
            throw new UserNotFoundException(message: 'User not found');
        }
        $validatedData = $request->validated();
        //  $user->first_name = $validatedData["first_name"];
        //  $user->last_name = $validatedData["last_name"];
        //  $user->email = $validatedData["email"];
        //  $user->save();
        $user->update([...$validatedData]);
        return new UserResource($user);
    }

    public function deleteUser(int $userId): void
    {
        $user = User::find($userId);
        if (is_null($user)) {
            throw new UserNotFoundException(message: 'User not found');
        }
        $user->delete();
    }

}
