<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\CatatanAbsensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $records = CatatanAbsensi::query()->where('user_id', $request->user()->id)
            ->when($request->filled('q'), fn ($query) => $query->whereDate('attendance_date', $request->input('q')))
            ->latest('attendance_date')->paginate(15)->withQueryString();

        return view('guru.absensi.daftar', ['records' => $records, 'today' => now()->toDateString()]);
    }

    public function store(Request $request)
    {
        CatatanAbsensi::firstOrCreate(
            ['user_id' => $request->user()->id, 'attendance_date' => today()],
            ['checked_in_at' => now(), 'status' => 'hadir'],
        );

        return back()->with('status', 'Kehadiran hari ini berhasil dicatat.');
    }
}
