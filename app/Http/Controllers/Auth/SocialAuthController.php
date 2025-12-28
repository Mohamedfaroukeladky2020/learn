<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;




class SocialAuthController extends Controller
{
    public function facebookRedirect()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function facebookCallback()
    {
        $fbUser = Socialite::driver('facebook')->user();

        $user = User::where('provider', 'facebook')
            ->where('provider_id', $fbUser->id)
            ->first();

        if (! $user) {
            // لو الإيميل موجود قبل كده
            $user = User::where('email', $fbUser->email)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $fbUser->name,
                    'email' => $fbUser->email,
                    'provider' => 'facebook',
                    'provider_id' => $fbUser->id,
                    'password' => bcrypt(Str::random(24)),
                    'mobile' => 'mobile_' . Str::random(8),
                    'email_verified_at' => now(),
                ]);
            } else {
                // ربط الحساب القديم بالفيسبوك
                $user->update([
                    'provider' => 'facebook',
                    'provider_id' => $fbUser->id,
                ]);
            }
        }

        Auth::login($user, true);

        return redirect()->route('dashboard');
    }
}
