<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function index()
    {
        return view('welcome');
    }
    public function redirectToGoggle()
    {
        return Socialite::driver('google')->stateless()->setHttpClient(
            new \GuzzleHttp\Client(['verify' => false])
        )->redirect();
    }

    public function handleGoggleCallback()
    {
        try {
            // Use stateless() if you are not maintaining sessions
            $user = Socialite::driver('google')->stateless()->user();

            // Check for existing user
            $finduser = User::where('email', $user->email)->first();
            if ($finduser) {
                Auth::login($finduser);
                return redirect()->route('dashboard');
            } else {
                // Create a new user
                $newUser = User::create([
                    'username' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'email_verified_at' => now(),
                    'password' => bcrypt('password'),
                ]);
                Auth::login($newUser);
                return redirect()->route('dashboard');
            }

        } catch (\Exception $exception) {
            // Print the exact error message for debugging
            dd($exception->getMessage());
        }
    }


    public function redirectToGithub()
    {
        return Socialite::driver('github')->redirect();

    }

    public function handleGithubCallback()
    {
        try {
            $user = Socialite::driver('github')->user();
            $finduser = User::where('email', $user->email)->first();

            if ($finduser) {
                Auth::login($finduser);
                return redirect()->route('dashboard');

            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'email_verified_at' => now(),
                    'password' => encrypt('password'),
                ]);
                $newUser->assignRole('User');
                Auth::login($newUser);
                return redirect()->route('dashboard');
            }

        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }
}
