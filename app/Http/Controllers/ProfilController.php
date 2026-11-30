<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    private const SUBJECTS = ['Matematika', 'Bahasa Indonesia', 'IPA', 'Bahasa Inggris', 'IPS', 'PPKn', 'PJOK', 'Seni Budaya', 'Prakarya', 'Informatika'];

    public function edit(Request $request): View
    {
        $user = $request->user();
        $homeroomClass = $user->isGuru()
            ? Kelas::query()->where('wali_kelas_id', $user->id)->orderBy('tingkat')->orderBy('rombel')->first()
            : null;
        $activeScheduleCount = $user->isGuru()
            ? JadwalPelajaran::query()->where('guru_id', $user->id)->count()
            : 0;

        return view('profil.ubah', [
            'user' => $user,
            'homeroomClass' => $homeroomClass,
            'activeScheduleCount' => $activeScheduleCount,
            'subjects' => self::SUBJECTS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'current_password' => ['required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($user->isGuru()) {
            $rules['subject'] = ['required', Rule::in(self::SUBJECTS)];
        }

        $data = $request->validate($rules);
        $profileData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
        ];

        if ($user->isGuru()) {
            $profileData['subject'] = $data['subject'];
        }

        if (filled($data['new_password'] ?? null)) {
            $profileData['password'] = $data['new_password'];
        }

        $oldPhotoPath = $user->profile_photo_path;
        if ($request->hasFile('photo')) {
            $profileData['profile_photo_path'] = $request->file('photo')->store('profile-photos', 'public');
        }

        $user->update($profileData);

        if (isset($profileData['profile_photo_path']) && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return back()->with('status', 'Perubahan profil berhasil disimpan.');
    }
}
