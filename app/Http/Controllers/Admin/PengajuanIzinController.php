<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use App\Notifications\NotifikasiPengajuanIzin;
use Illuminate\Http\Request;

class PengajuanIzinController extends Controller
{
    public function index()
    {
        return view('admin.izin.daftar', ['requests' => PengajuanIzin::with(['user', 'jadwal.kelas'])->latest()->paginate(20)]);
    }

    public function update(Request $request, PengajuanIzin $pengajuanIzin)
    {
        $data = $request->validate(['status' => ['required', 'in:approved,rejected'], 'admin_note' => ['nullable', 'string', 'max:1000']]);
        $pengajuanIzin->update($data);
        $pengajuanIzin->user->notify(new NotifikasiPengajuanIzin($pengajuanIzin, 'Status pengajuan izin diperbarui', 'Pengajuan izin Anda '.$data['status'].'.'));

        return back()->with('status', 'Status pengajuan izin diperbarui.');
    }
}
