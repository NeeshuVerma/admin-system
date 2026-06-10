<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(5);

        return view('user.user', compact('users'));
    }

    public function store(Request $request)
    {
        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')
                ->store('users', 'public');
        }

        $permission = $request->permission;

        if ($request->role === 'admin') {
            $permission = 'admin';
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'image' => $image,
            'permission' => $permission,
        ]);

        event(new Registered($user));

        return back();
    }

    public function show(User $user)
    {
        return view('user.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'permission' => $request->permission,
        ];

        if ($request->hasFile('image')) {

            if ($user->image) {
                Storage::disk('public')
                    ->delete($user->image);
            }

            $data['image'] =
                $request->file('image')
                    ->store('users', 'public');
        }

        if ($request->role === 'admin') {
            $data['permission'] = 'admin';
        }

        $user->update($data);

        return redirect('/users');
    }

    public function destroy(User $user)
    {
        if ($user->image) {
            Storage::disk('public')
                ->delete($user->image);
        }

        $user->delete();

        return back();
    }
}
