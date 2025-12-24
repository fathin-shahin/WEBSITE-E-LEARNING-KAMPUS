<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        $user = Auth::user();
        
        // Eager load relationships needed for view
        $mahasiswa = Mahasiswa::with('user')->where('user_id', $user->id)->firstOrFail();

        return view('mahasiswa.profile.edit', compact('mahasiswa'));
    }

    /**
     * Update the profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $mahasiswa = $user->mahasiswa;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Update User
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->hasFile('file_ijazah')) {
            if ($mahasiswa->file_ijazah) {
                if (Storage::disk('public')->exists($mahasiswa->file_ijazah)) {
                    Storage::disk('public')->delete($mahasiswa->file_ijazah);
                }
            }
            $file = $request->file('file_ijazah');
            $filename = time() . '_' . $file->getClientOriginalName();
            $mahasiswa->file_ijazah = $file->storeAs('ijazah', $filename, 'public');
            $mahasiswa->save();
        }

        $user->update($userData);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Delete the user's avatar.
     */
    public function deleteAvatar()
    {
        $user = Auth::user();

        // Delete avatar file if exists
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Set avatar to null
        $user->update(['avatar' => null]);

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }
}
