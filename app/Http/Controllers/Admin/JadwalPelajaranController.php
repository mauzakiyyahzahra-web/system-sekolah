<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\User;
use App\Notifications\NotifikasiAkademik;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JadwalPelajaranController extends Controller
{
    private const SUBJECTS = ['Matematika', 'Bahasa Indonesia', 'IPA', 'Bahasa Inggris', 'IPS', 'PPKn', 'PJOK', 'Seni Budaya', 'Prakarya', 'Informatika'];

    private const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function index(): View
    {
        $schedules = JadwalPelajaran::query()
            ->with(['kelas', 'guru:id,name'])
            ->get()
            ->sortBy(fn (JadwalPelajaran $schedule): string => sprintf('%s-%s', $schedule->tanggal?->format('Y-m-d') ?? '9999-'.sprintf('%02d', array_search($schedule->hari, self::DAYS, true)), $schedule->jam_mulai))
            ->values();

        return view('admin.jadwal.daftar', compact('schedules'));
    }

    public function create(): View
    {
        return view('admin.jadwal.buat', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($this->hasConflict($data)) {
            return back()->withErrors(['jam_mulai' => 'Jadwal bentrok dengan kelas atau guru yang sudah terjadwal.'])->withInput();
        }

        $jadwal = JadwalPelajaran::create($data);
        $this->notifyTeachers(
            [$jadwal->guru_id],
            'Jadwal mengajar baru',
            'Jadwal '.$jadwal->mata_pelajaran.' pada '.$jadwal->tanggal->format('d/m/Y').' telah ditambahkan.',
        );

        return redirect()->route('admin.jadwal.daftar')->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(JadwalPelajaran $jadwal): View
    {
        return view('admin.jadwal.ubah', [
            ...$this->formOptions(),
            'jadwal' => $jadwal,
        ]);
    }

    public function update(Request $request, JadwalPelajaran $jadwal): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($this->hasConflict($data, $jadwal)) {
            return back()->withErrors(['jam_mulai' => 'Jadwal bentrok dengan kelas atau guru yang sudah terjadwal.'])->withInput();
        }

        $previousTeacherId = $jadwal->guru_id;
        $jadwal->update($data);
        $this->notifyTeachers(
            [$previousTeacherId, $jadwal->guru_id],
            'Jadwal mengajar diperbarui',
            'Jadwal '.$jadwal->mata_pelajaran.' pada '.$jadwal->tanggal->format('d/m/Y').' telah diperbarui.',
        );

        return redirect()->route('admin.jadwal.daftar')->with('status', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(JadwalPelajaran $jadwal): RedirectResponse
    {
        $this->notifyTeachers(
            [$jadwal->guru_id],
            'Jadwal mengajar dihapus',
            'Jadwal '.$jadwal->mata_pelajaran.' pada '.$jadwal->tanggal?->format('d/m/Y').' telah dihapus.',
        );
        $jadwal->delete();

        return redirect()->route('admin.jadwal.daftar')->with('status', 'Jadwal berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'classes' => Kelas::query()->orderBy('tingkat')->orderBy('rombel')->get(),
            'teachers' => User::query()->where('role', 'guru')->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'subjects' => self::SUBJECTS,
        ];
    }

    /**
     * @return array{kelas_id: int, guru_id: int, mata_pelajaran: string, hari: string, tanggal: string, jam_mulai: string, jam_selesai: string}
     */
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'integer', Rule::exists('kelas', 'id')],
            'guru_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn (Builder $query) => $query->where('role', 'guru')->where('is_active', true)),
            ],
            'mata_pelajaran' => ['required', Rule::in(self::SUBJECTS)],
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        $dayIndex = (int) date('N', strtotime($data['tanggal'])) - 1;
        $data['hari'] = self::DAYS[$dayIndex];

        return $data;
    }

    /**
     * @param  array{kelas_id: int, guru_id: int, mata_pelajaran: string, hari: string, tanggal: string, jam_mulai: string, jam_selesai: string}  $data
     */
    private function hasConflict(array $data, ?JadwalPelajaran $jadwal = null): bool
    {
        return JadwalPelajaran::query()
            ->when($jadwal, fn ($query) => $query->whereKeyNot($jadwal->id))
            ->where('hari', $data['hari'])
            ->where(function ($query) use ($data) {
                $query->whereNull('tanggal')->orWhereDate('tanggal', $data['tanggal']);
            })
            ->where(function ($query) use ($data) {
                $query->where('kelas_id', $data['kelas_id'])
                    ->orWhere('guru_id', $data['guru_id']);
            })
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();
    }

    /** @param array<int, int> $teacherIds */
    private function notifyTeachers(array $teacherIds, string $title, string $message): void
    {
        $teachers = User::query()
            ->whereIn('id', array_unique($teacherIds))
            ->where('role', 'guru')
            ->where('is_active', true)
            ->get();

        Notification::send($teachers, new NotifikasiAkademik($title, $message, 'guru.jadwal-saya.daftar'));
    }
}
