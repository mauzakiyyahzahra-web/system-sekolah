<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $subject = $request->string('subject')->toString();
        $subjects = ['Matematika', 'Bahasa Indonesia', 'IPA', 'Bahasa Inggris', 'IPS', 'PPKn', 'PJOK', 'Seni Budaya', 'Prakarya', 'Informatika'];

        $gurus = User::query()->where('role', 'guru')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            }))
            ->when(in_array($subject, $subjects, true), fn ($query) => $query->where('subject', $subject))
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('is_active', $status === 'active'))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $deletedCount = User::onlyTrashed()->where('role', 'guru')->count();

        return view('admin.guru.daftar', compact('gurus', 'search', 'status', 'subject', 'subjects', 'deletedCount'));
    }

    public function export(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Nama Guru', 'NIP', 'Email', 'Mata Pelajaran', 'Status Akun', 'Tanggal Bergabung']);

            User::query()->where('role', 'guru')->orderBy('name')->cursor()->each(function (User $guru) use ($output): void {
                fputcsv($output, [
                    $guru->name,
                    $guru->nip,
                    $guru->email,
                    $guru->subject,
                    $guru->is_active ? 'Aktif' : 'Diblokir',
                    $guru->created_at?->format('Y-m-d'),
                ]);
            });

            fclose($output);
        }, 'data-guru.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function create()
    {
        return view('admin.guru.buat');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:30', 'unique:users,nip'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'subject' => ['required', Rule::in(['Matematika', 'Bahasa Indonesia', 'IPA', 'Bahasa Inggris', 'IPS', 'PPKn', 'PJOK', 'Seni Budaya', 'Prakarya', 'Informatika'])],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $generatedPassword = blank($data['password'] ?? null) ? Str::password(16) : null;
        $data['password'] = $generatedPassword ?? Hash::make($data['password']);
        User::create([...$data, 'role' => 'guru']);

        $redirect = redirect()->route('admin.guru.daftar')
            ->with('status', 'Data guru berhasil ditambahkan.');

        return $generatedPassword ? $redirect->with('generatedPassword', $generatedPassword) : $redirect;
    }

    public function edit(User $guru)
    {
        abort_unless($guru->role === 'guru', 404);

        return view('admin.guru.ubah', compact('guru'));
    }

    public function update(Request $request, User $guru)
    {
        abort_unless($guru->role === 'guru', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:30', Rule::unique('users', 'nip')->ignore($guru->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($guru->id)],
            'subject' => ['required', Rule::in(['Matematika', 'Bahasa Indonesia', 'IPA', 'Bahasa Inggris', 'IPS', 'PPKn', 'PJOK', 'Seni Budaya', 'Prakarya', 'Informatika'])],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $guru->update($data);

        return redirect()->route('admin.guru.daftar')->with('status', 'Data guru berhasil diperbarui.');
    }

    public function destroy(User $guru)
    {
        abort_unless($guru->role === 'guru', 404);
        $guru->delete();

        return redirect()->route('admin.guru.daftar')->with('status', 'Akun guru dipindahkan ke data terhapus.');
    }

    public function trash()
    {
        return view('admin.guru.terhapus', [
            'gurus' => User::onlyTrashed()->where('role', 'guru')->latest('deleted_at')->paginate(10),
        ]);
    }

    public function restore(int $id)
    {
        User::onlyTrashed()->where('role', 'guru')->findOrFail($id)->restore();

        return redirect()->route('admin.guru.terhapus')->with('status', 'Akun guru berhasil dipulihkan.');
    }
}
