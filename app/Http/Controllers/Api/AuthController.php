<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

    class AuthController extends Controller
{
    public function register(Request $req)
    {
        $user = User::create([
            'name'=>$req->name,
            'email'=>$req->email,
            'password'=>bcrypt($req->password),
            'role'=>$req->role ?? 'user'
        ]);

        $token = $user->createToken('api')->plainTextToken;
        return ['token'=>$token];
    }

    public function login(Request $req)
    {
        if(!Auth::attempt($req->only('email','password')))
            return response()->json(['msg'=>'Invalid'],401);

        $user = Auth::user();
        $token = $user->createToken('api')->plainTextToken;
        return ['token'=>$token];
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return ['msg'=>'Logged out'];
    }
}
