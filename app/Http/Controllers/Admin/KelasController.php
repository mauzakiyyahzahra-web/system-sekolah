<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    private const LEVELS = ['VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    private const SECTIONS = ['A', 'B', 'C', 'D', 'E', 'F'];

    public function index(Request $request): View
    {
        $level = $request->string('tingkat')->toString();
        $classes = Kelas::query()
            ->with('waliKelas:id,name')
            ->when(in_array($level, self::LEVELS, true), fn ($query) => $query->where('tingkat', $level))
            ->get()
            ->sortBy(fn (Kelas $kelas): string => sprintf('%02d-%s', array_search($kelas->tingkat, self::LEVELS, true), $kelas->rombel))
            ->values();
        $classCounts = Kelas::query()->selectRaw('tingkat, count(*) as total')->groupBy('tingkat')->pluck('total', 'tingkat');
        $teachers = User::query()->where('role', 'guru')->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        $registeredClassNames = Kelas::query()
            ->get(['tingkat', 'rombel'])
            ->map(fn (Kelas $kelas): string => $kelas->tingkat.' '.$kelas->rombel);
        $classOptions = collect(self::LEVELS)
            ->flatMap(fn (string $grade) => collect(self::SECTIONS)->map(fn (string $section): array => [
                'name' => $grade.' '.$section,
                'exists' => $registeredClassNames->contains($grade.' '.$section),
            ]))
            ->values();

        return view('admin.kelas.daftar', compact('classes', 'classCounts', 'level', 'teachers'))
            ->with(['levels' => self::LEVELS, 'classOptions' => $classOptions]);
    }

    public function store(Request $request): RedirectResponse
    {
        $normalizedClassName = strtoupper(trim($request->string('nama_kelas')->toString()));
        preg_match('/^(VII|VIII|IX|X|XI|XII)\s+([A-F])$/', $normalizedClassName, $classNameParts);

        $data = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:20', 'regex:/^(VII|VIII|IX|X|XI|XII)\s+[A-F]$/i'],
            'jumlah_siswa' => ['required', 'integer', 'between:0,100'],
            'wali_kelas_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(fn (Builder $query) => $query->where('role', 'guru')->where('is_active', true)),
            ],
            'ruang' => ['required', 'string', 'max:30'],
        ], [
            'nama_kelas.regex' => 'Gunakan format tingkat dan rombel, misalnya VII D atau XII A.',
        ]);

        $tingkat = $classNameParts[1];
        $rombel = $classNameParts[2];

        if (Kelas::query()->where('tingkat', $tingkat)->where('rombel', $rombel)->exists()) {
            return back()
                ->withErrors(['nama_kelas' => 'Kelas dengan tingkat dan rombel tersebut sudah terdaftar.'])
                ->withInput();
        }

        $data['tingkat'] = $tingkat;
        $data['rombel'] = $rombel;
        $data['kehadiran_bulanan'] = 0;
        unset($data['nama_kelas']);

        Kelas::create($data);

        return redirect()->route('admin.kelas.daftar')->with('status', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas): View
    {
        $teachers = User::query()->where('role', 'guru')->orderBy('name')->get(['id', 'name']);

        return view('admin.kelas.ubah', compact('kelas', 'teachers'))->with('levels', self::LEVELS);
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $data = $request->validate([
            'tingkat' => ['required', Rule::in(self::LEVELS)],
            'rombel' => [
                'required',
                Rule::in(self::SECTIONS),
                Rule::unique('kelas', 'rombel')
                    ->where('tingkat', $request->input('tingkat'))
                    ->ignore($kelas->id),
            ],
            'ruang' => ['required', 'string', 'max:30'],
            'jumlah_siswa' => ['required', 'integer', 'between:0,100'],
            'wali_kelas_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn (Builder $query) => $query->where('role', 'guru')),
            ],
            'kehadiran_bulanan' => ['required', 'integer', 'between:0,100'],
        ]);

        $kelas->update($data);

        return redirect()->route('admin.kelas.daftar')->with('status', 'Data kelas berhasil diperbarui.');
    }
}
