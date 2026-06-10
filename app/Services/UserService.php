<?php

namespace App\Services;

use App\Events\NewUserRegistered;
use App\Events\UserRegistered;
use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function register(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->notify(new WelcomeNotification);

        event(new NewUserRegistered($user->name));

        event(new UserRegistered($user));

        return $user;
    }
}
