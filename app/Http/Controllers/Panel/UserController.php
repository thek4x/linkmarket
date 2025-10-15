<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('panel.users.list');
    }

    public function edit(User $user)
    {
        return view('panel.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'kredi' => 'required|integer|min:0',
        ]);

        $user->update($request->only('name', 'email', 'kredi'));
        return redirect()->route('panel.users.index')->with('success', 'Kullanıcı başarıyla güncellendi.');
    }

    public function delete(User $user)
    {
        $user->delete();
        return redirect()->route('panel.users.index')->with('success', 'Kullanıcı başarıyla silindi.');
        // return redirect()->route('panel.users.index')->with('success', 'Kullanıcı başarıyla güncellendi.');
    }
}
