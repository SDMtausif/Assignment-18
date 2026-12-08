<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function user(Request $request)
    {
        return ApiResponse::success([
            'user' => $request->user(),
        ], 'User retrieved successfully');
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $user->update($request->validated());

        return ApiResponse::success([
            'user' => $user->refresh(),
        ], 'User updated successfully');
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $user = $request->user();

        if (! Hash::check($request->validated('old_password'), $user->password)) {
            return ApiResponse::error(
                'Old password is incorrect',
                422,
                ['old_password' => ['Old password is incorrect']]
            );
        }

        $user->update([
            'password' => $request->validated('password'),
        ]);

        // Revoke other tokens after a password change; keep this request's token active.
        $currentToken = $user->currentAccessToken();
        $user->tokens()
            ->when($currentToken, fn ($query) => $query->where('id', '!=', $currentToken->id))
            ->delete();

        return ApiResponse::success([
            'user' => $user->refresh(),
        ], 'Password changed successfully');
    }
}
