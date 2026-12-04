<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'admin')->orderBy('email')->get()
            ->merge(User::where('role', 'moderator')->orderBy('email')->get())
            ->merge(User::where('role', 'user')->orderBy('email')->get());

        return view('users', compact('users'));
    }

    public function toggleRole(User $user)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        if ($user->role === 'user') {
            $user->role = 'moderator';
        } elseif ($user->role === 'moderator') {
            $user->role = 'user';
        } else {
            return back()->with('status', 'Роль администратора изменить нельзя');
        }

        $user->save();

        return back()->with('status', 'Роль обновлена');
    }
}
