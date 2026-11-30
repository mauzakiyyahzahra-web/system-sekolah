<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\PengajuanIzin;
use App\Models\User;
use App\Notifications\NotifikasiPengajuanIzin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengajuanIzinController extends Controller
{
    private const REASONS = [
        'sakit' => 'Sakit',
        'izin_keluarga' => 'Izin keluarga',
        'keperluan_lainnya' => 'Keperluan penting lainnya',
    ];

    public function index(Request $request): View
    {
        $schedules = JadwalPelajaran::query()
            ->where('guru_id', $request->user()->id)
            ->with('kelas:id,tingkat,rombel')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();
        $classes = $schedules->pluck('kelas')
            ->unique('id')
            ->sortBy(fn ($kelas): string => sprintf('%02d-%s', $kelas->tingkat, $kelas->rombel))
            ->values();
        $requests = PengajuanIzin::query()
            ->where('user_id', $request->user()->id)
            ->with('jadwal.kelas')
            ->latest()
            ->paginate(15);

        return view('guru.izin.daftar', compact('requests', 'schedules', 'classes'))
            ->with('reasons', self::REASONS);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'starts_on' => ['required', 'date', 'after_or_equal:today'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'jadwal_id' => [
                'required',
                'integer',
                Rule::exists('jadwal_pelajaran', 'id')
                    ->where(fn ($query) => $query
                        ->where('guru_id', $request->user()->id)
                        ->where('kelas_id', $request->integer('kelas_id'))),
            ],
            'reason_category' => ['required', Rule::in(array_keys(self::REASONS))],
            'details' => ['required', 'string', 'max:1800'],
        ]);

        $schedule = JadwalPelajaran::query()
            ->where('guru_id', $request->user()->id)
            ->findOrFail($data['jadwal_id']);
        $leave = $request->user()->leaveRequests()->create([
            'jadwal_id' => $schedule->id,
            'starts_on' => $data['starts_on'],
            'ends_on' => $data['starts_on'],
            'reason_category' => $data['reason_category'],
            'reason' => $data['details'],
        ]);
        $admins = User::query()->where('role', 'admin')->get();
        Notification::send($admins, new NotifikasiPengajuanIzin(
            $leave,
            'Pengajuan izin baru',
            'Guru '.$request->user()->name.' mengajukan izin mengajar.',
        ));

        return back()->with('status', 'Pengajuan izin terkirim kepada Operator Sekolah.');
    }
}
