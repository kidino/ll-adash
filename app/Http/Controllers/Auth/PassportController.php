<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class PassportController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('laravelpassport')->redirect();
    }

    public function callback()
    {
        $passportUser = Socialite::driver('laravelpassport')->user();

        $user = User::firstOrCreate([
            'email' => $passportUser->getEmail(),
        ], [
            'name' => $passportUser->getName() ?? explode('@', $passportUser->getEmail())[0],
            'password' => Hash::make(Str::random(32)),
        ]);

        Auth::login($user);

        return redirect('/dashboard');

    }
}
