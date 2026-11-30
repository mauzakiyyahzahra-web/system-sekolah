<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Guru\KalenderController as GuruKalenderController;
use App\Models\AgendaKalender;
use App\Models\User;
use App\Notifications\NotifikasiAkademik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KalenderController extends Controller
{
    public function index(Request $request): View
    {
        $calendarView = app(GuruKalenderController::class)->index($request);

        return view('admin.kalender.daftar', $calendarView->getData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
            'category' => ['required', Rule::in(['academic', 'exam', 'holiday', 'school'])],
        ]);
        AgendaKalender::create($data);

        $teachers = User::query()
            ->where('role', 'guru')
            ->where('is_active', true)
            ->get();
        Notification::send($teachers, new NotifikasiAkademik(
            'Agenda akademik baru',
            'Agenda "'.$data['title'].'" telah ditambahkan ke kalender sekolah.',
            'guru.kalender.daftar',
        ));

        return back()->with('status', 'Agenda akademik berhasil ditambahkan.');
    }
}
