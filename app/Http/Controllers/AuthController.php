<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){
        return view('login');
    }
    public function loginUser(LoginUserRequest $request){
        $data = $request->validated();
        $login = $data['login'];
        $password = $data['password'];

        // Check if login is email or username
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if(auth()->attempt([$field => $login, 'password' => $password])){
            return redirect()->route('dashboard');
        }
        return back()->with(['error' => 'Invalid Credentials!!!']);
    }
    public function register(){
        return view('register');
    }
    public function registerUser(RegisterUserRequest $request){
        $data = $request->validated();
        $user = User::create($data);
        auth()->login($user);
        return redirect()->route('profile');

    }
    public function logout(){
        auth()->logout();
        return redirect()->route('login');
    }

    public function checkUsername(Request $request){
        $username = $request->username;
        $exists = User::where('username', $username)->exists();
        return response()->json(['available' => !$exists]);
    }
}
