<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Support\Base64Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('pegawai.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'foto_profil_crop' => 'nullable|string|max:3145728',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $newPhotoPath = null;

        if ($request->filled('foto_profil_crop')) {
            try {
                $newPhotoPath = Base64Image::storePublic(
                    $request->input('foto_profil_crop'),
                    'profile_photos',
                    'profile_'.$user->id,
                    ['image/png']
                );
            } catch (InvalidArgumentException $e) {
                return back()
                    ->withErrors(['foto_profil_crop' => $e->getMessage()])
                    ->withInput();
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $oldPhotoPath = $user->foto_profil;

        if ($newPhotoPath !== null) {
            $user->foto_profil = $newPhotoPath;
        }

        try {
            $user->save();
        } catch (\Throwable $e) {
            if ($newPhotoPath !== null) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        if ($newPhotoPath !== null && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('pegawai.profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
