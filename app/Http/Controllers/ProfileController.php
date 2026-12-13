<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->fresh();

        $totalCreatedQuizzes = Quiz::where('user_id', $user->id)->count();

        $playedQuery = Participant::where('user_id', $user->id);
        $totalPlayedGames = (clone $playedQuery)->count();
        $totalScore = (int) (clone $playedQuery)->sum('total_score');

        return view('profile.edit', [
            'user' => $user,
            'totalCreatedQuizzes' => $totalCreatedQuizzes,
            'totalPlayedGames' => $totalPlayedGames,
            'totalScore' => $totalScore,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama tampilan wajib diisi.',
            'name.max' => 'Nama tampilan maksimal 120 karakter.',
            'avatar.image' => 'File yang diunggah harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $avatarPath = $user->avatar;

        if ($request->boolean('remove_avatar')) {
            if ($avatarPath && Storage::disk('public')->exists($avatarPath)) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = null;
        }

        if ($request->hasFile('avatar')) {
            if ($avatarPath && Storage::disk('public')->exists($avatarPath)) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user->forceFill([
            'name' => trim($validated['name']),
            'avatar' => $avatarPath,
        ])->save();

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
