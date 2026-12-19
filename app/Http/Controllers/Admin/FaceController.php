<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaceEmbedding;
use App\Models\User;
use App\Support\Base64Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class FaceController extends Controller
{
    public function register($id)
    {
        $pegawai = User::where('role', 'pegawai')->findOrFail($id);
        $hasFace = $pegawai->faceEmbedding()->exists();

        return view('admin.pegawai.register-face', compact('pegawai', 'hasFace'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'descriptor' => 'required|array|size:128',
            'descriptor.*' => 'required|numeric',
            'photo' => 'nullable|string|max:3145728',
        ]);

        $pegawai = User::where('role', 'pegawai')->findOrFail($id);
        $photoPath = null;

        if ($request->filled('photo')) {
            try {
                $photoPath = Base64Image::storePublic(
                    $request->photo,
                    'face_photos',
                    'face_'.$pegawai->id,
                    ['image/png', 'image/jpeg']
                );
            } catch (InvalidArgumentException $e) {
                return response()->json(['error' => $e->getMessage()], 422);
            }
        }

        try {
            $oldPhoto = $pegawai->faceEmbedding?->photo_path;

            FaceEmbedding::updateOrCreate(
                ['user_id' => $pegawai->id],
                [
                    'descriptor' => $request->descriptor,
                    'photo_path' => $photoPath,
                ]
            );

            if ($oldPhoto && $oldPhoto !== $photoPath) {
                Storage::disk('public')->delete($oldPhoto);
            }

            return response()->json([
                'message' => 'Wajah dan foto berhasil didaftarkan!',
            ], 200);
        } catch (\Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            Log::error('Gagal menyimpan data wajah', [
                'user_id' => $pegawai->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Terjadi kesalahan saat menyimpan data wajah.',
            ], 500);
        }
    }

    public function destroy($id)
    {
        $pegawai = User::where('role', 'pegawai')->findOrFail($id);

        if ($pegawai->faceEmbedding) {
            if ($pegawai->faceEmbedding->photo_path) {
                Storage::disk('public')->delete($pegawai->faceEmbedding->photo_path);
            }
            $pegawai->faceEmbedding->delete();
        }

        return redirect()->back()->with('success', 'Data wajah berhasil dihapus.');
    }
}
