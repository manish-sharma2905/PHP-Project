<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Relationship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return response()->json(User::paginate(10));
    }

    // POST /api/users/{id}/relationships
    public function addFriend($id)
    {
        $authId = request()->get('auth_user_id');

        if (!$authId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        if ($authId === $id) {
            return response()->json(['error' => 'Cannot self link'], 409);
        }

        DB::transaction(function () use ($authId, $id) {
            Relationship::firstOrCreate([
                'user_id'   => $authId,
                'friend_id' => $id
            ]);

            Relationship::firstOrCreate([
                'user_id'   => $id,
                'friend_id' => $authId
            ]);
        });

        return response()->json(['message' => 'Friend added']);
    }
}
