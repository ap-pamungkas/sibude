<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = User::find(auth()->user()->id);


        return view('admin.profile.index', compact('profile'));
    }

    public function edit($id)
    {
       $profile = User::findOrFail($id);
    return view('admin.profile.edit', compact('profile'));
    }

   public function update(Request $request, $id)
{
    $profile = User::findOrFail($id);

    $validated = $request->validate([
        'username' => 'required|string|max:255|unique:users,username,' . $profile->id,
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|max:255|unique:users,email,' . $profile->id,
        'password' => 'nullable|min:6|confirmed',
    ]);

    $profile->username = $validated['username'];
    $profile->name     = $validated['name'];
    $profile->email    = $validated['email'];

    if (!empty($validated['password'])) {
        $profile->password = bcrypt($validated['password']);
    }

    $profile->save();

    return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
}
}
