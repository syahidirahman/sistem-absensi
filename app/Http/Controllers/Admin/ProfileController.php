<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile.index');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'foto_profil_crop' => 'nullable|string|max:3145728',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $newPhotoPath = null;

        if ($request->filled('foto_profil_crop')) {
            $imageData = $request->input('foto_profil_crop');

            if (!preg_match('/^data:image\/png;base64,/', $imageData)) {
                return back()
                    ->withErrors([
                        'foto_profil_crop' => 'Format foto tidak valid.'
                    ])
                    ->withInput();
            }

            $base64 = substr(
                $imageData,
                strpos($imageData, ',') + 1
            );

            $decodedImage = base64_decode($base64, true);

            if (
                $decodedImage === false ||
                strlen($decodedImage) > 2 * 1024 * 1024
            ) {
                return back()
                    ->withErrors([
                        'foto_profil_crop' => 'Ukuran foto hasil crop maksimal 2 MB.'
                    ])
                    ->withInput();
            }

            $imageInfo = getimagesizefromstring($decodedImage);

            if (
                $imageInfo === false ||
                ($imageInfo['mime'] ?? '') !== 'image/png'
            ) {
                return back()
                    ->withErrors([
                        'foto_profil_crop' => 'File hasil crop bukan gambar PNG yang valid.'
                    ])
                    ->withInput();
            }

            $newPhotoPath = 'profile_photos/profile_'
                . $user->id . '_'
                . Str::uuid() . '.png';

            $stored = Storage::disk('public')->put(
                $newPhotoPath,
                $decodedImage
            );

            if (!$stored) {
                return back()
                    ->withErrors([
                        'foto_profil_crop' => 'Foto gagal disimpan. Silakan coba kembali.'
                    ])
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

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profil admin berhasil diperbarui!');
    }
}
