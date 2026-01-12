<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;   
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ApiToken;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'User not found');
        }

        $token = bin2hex(random_bytes(20));

        ApiToken::create([
            'user_id'   => $user->id,
            'token_hash'=> hash('sha256', $token),
            'expires_at'=> now()->addHour()
        ]);

        return view('dashboard', compact('token'));
    }
}
