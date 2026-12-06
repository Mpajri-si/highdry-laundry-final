<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
   public function edit()
{
    return view('customer.profile', ['user' => auth()->user()]);
}

public function update(Request $request)
{
    $user = auth()->user();
    $data = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
    ]);
    $user->update($data);
    return back()->with('success', 'Profil diperbarui.');
}

public function password(Request $request)
{
    $request->validate([
        'current_password' => 'required|current_password',
        'password' => 'required|min:8|confirmed',
    ]);
    auth()->user()->update(['password' => Hash::make($request->password)]);
    return back()->with('success', 'Password berhasil diubah.');
}
}
