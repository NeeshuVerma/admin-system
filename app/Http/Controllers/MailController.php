<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function test()
    {
        $user = User::first();

        Mail::to('YOUR_SECOND_EMAIL@gmail.com')
            ->send(new WelcomeMail($user));

        return 'Mail Sent Successfully';
    }
}
