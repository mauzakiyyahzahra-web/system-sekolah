@extends('layout.aplikasi')

@section('content')
<section class="flex-1 overflow-y-auto bg-[#f3f7f5] p-5 text-sm sm:p-7">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#304538]">Direktori Guru</h1>
                <p class="mt-1 text-sm text-[#829187]">Kelola profil, mata pelajaran, dan akses akun tenaga pengajar.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.guru.ekspor') }}" class="inline-flex h-11 items-center gap-2 rounded-xl border border-[#dfe8e2] bg-white px-4 font-semibold text-[#3f5949] transition hover:bg-[#f9fbfa]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3"/></svg><span>Export CSV</span></a>
                <a href="{{ route('admin.guru.terhapus') }}" class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#eaf1ed] px-4 font-semibold text-[#477456] transition hover:bg-[#e1ebe4]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 13h12l1-13M9 7V4h6v3"/></svg><span>Recycle Bin</span><span class="rounded-full bg-[#4B7D5C] px-1.5 py-0.5 text-[10px] leading-none text-white">{{ $deletedCount }}</span></a>
                <button type="button" data-open-teacher-modal class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#4B7D5C] px-4 font-semibold text-white shadow-[0_5px_12px_rgba(75,125,92,0.18)] transition hover:bg-[#3f6d4f]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg><span>Tambah Guru</span></button>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                <p>{{ session('status') }}</p>
                @if (session('generatedPassword'))
                    <p class="mt-1">Password awal (salin dan berikan kepada guru): <code class="rounded bg-white px-2 py-1 font-semibold">{{ session('generatedPassword') }}</code></p>
                @endif
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.05)]">
            <form method="GET" class="flex flex-wrap items-center justify-between gap-3 border-b border-[#edf1ee] p-4 sm:p-5">
                <label class="relative block w-full sm:max-w-[420px]">
                    <span class="sr-only">Cari nama, NIP, atau email guru</span>
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#91a097]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m16 16 4 4"/></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau NIP guru..." class="h-11 w-full rounded-xl border border-[#e3ebe6] bg-white pl-10 pr-4 text-sm text-[#304538] outline-none placeholder:text-[#a0aaa3] focus:border-[#7da389] focus:ring-4 focus:ring-[#4B7D5C]/10">
                </label>
                <div class="flex flex-wrap items-center gap-2">
                    <label><span class="sr-only">Filter mata pelajaran</span><select name="subject" class="h-11 min-w-[180px] rounded-xl border border-[#e3ebe6] bg-white px-3 text-xs text-[#526258] outline-none focus:border-[#7da389]"><option value="">Semua Mata Pelajaran</option>@foreach ($subjects as $subjectOption)<option value="{{ $subjectOption }}" @selected($subject === $subjectOption)>{{ $subjectOption }}</option>@endforeach</select></label>
                    <label><span class="sr-only">Filter status akun</span><select name="status" class="h-11 min-w-[135px] rounded-xl border border-[#e3ebe6] bg-white px-3 text-xs text-[#526258] outline-none focus:border-[#7da389]"><option value="" @selected($status === '')>Semua Status</option><option value="active" @selected($status === 'active')>Aktif</option><option value="inactive" @selected($status === 'inactive')>Diblokir</option></select></label>
                    <button type="submit" aria-label="Terapkan filter" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-[#e3ebe6] text-[#718077] transition hover:bg-[#f8faf9]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16l-6.5 7.5V19l-3-1.5v-5L4 5Z"/></svg></button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] text-left">
                    <thead class="bg-[#f8faf9] text-[10px] uppercase tracking-wider text-[#849188]">
                        <tr><th class="px-4 py-3.5 font-semibold">Guru</th><th class="px-4 py-3.5 font-semibold">NIP</th><th class="px-4 py-3.5 font-semibold">Mata Pelajaran</th><th class="px-4 py-3.5 font-semibold">Status Akun</th><th class="px-4 py-3.5 font-semibold">Jadwal Minggu Ini</th><th class="px-4 py-3.5 text-right font-semibold">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf1ee]">
                        @forelse ($gurus as $guru)
                            <tr class="transition hover:bg-[#fbfcfb]">
                                <td class="whitespace-nowrap px-4 py-3"><div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e8f0eb] text-xs font-bold uppercase text-[#4B7D5C]">{{ collect(explode(' ', $guru->name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}</span><span class="flex flex-col"><span class="font-semibold text-[#304538]">{{ $guru->name }}</span><span class="mt-0.5 text-xs text-[#9aa59e]">{{ $guru->email }}</span></span></div></td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-[#718077]">{{ $guru->nip ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-[#718077]"><span class="rounded-lg bg-[#eff3f0] px-2.5 py-1.5">{{ $guru->subject ?? '—' }}</span></td>
                                <td class="whitespace-nowrap px-4 py-3">@if ($guru->is_active)<span class="inline-flex items-center gap-1.5 rounded-full bg-[#e8f2eb] px-2.5 py-1 text-[11px] font-semibold text-[#39764d]"><span class="h-1.5 w-1.5 rounded-full bg-[#438359]"></span>Aktif</span>@else<span class="inline-flex items-center gap-1.5 rounded-full bg-[#fcebea] px-2.5 py-1 text-[11px] font-semibold text-[#b64f49]"><span class="h-1.5 w-1.5 rounded-full bg-[#c45b53]"></span>Diblokir</span>@endif</td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-[#9aa59e]">—</td>
                                <td class="whitespace-nowrap px-4 py-3"><div class="flex justify-end gap-1.5"><a href="{{ route('admin.guru.ubah', $guru) }}" aria-label="Edit {{ $guru->name }}" title="Edit guru" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#f1f4f2] text-[#75847a] transition hover:bg-[#e8f0eb] hover:text-[#426d50]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/></svg></a><form method="POST" action="{{ route('admin.guru.hapus', $guru) }}" onsubmit="return confirm('Pindahkan akun ini ke data terhapus?')">@csrf @method('DELETE')<button type="submit" aria-label="Hapus {{ $guru->name }}" title="Pindahkan ke recycle bin" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#f1f4f2] text-[#75847a] transition hover:bg-[#fff0ee] hover:text-[#b65349]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 13h12l1-13M9 7V4h6v3"/></svg></button></form></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-14 text-center"><p class="font-semibold text-[#526258]">Belum ada data guru</p><p class="mt-1 text-sm text-[#929e96]">Akun guru yang ditambahkan akan muncul di sini.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-[#edf1ee] px-5 py-4 text-xs text-[#849188] sm:flex-row sm:items-center sm:justify-between"><p>Menampilkan {{ $gurus->firstItem() ?? 0 }}–{{ $gurus->lastItem() ?? 0 }} dari {{ $gurus->total() }} guru</p><div class="text-[#52715e]">{{ $gurus->links() }}</div></div>
        </div>
    </div>

    <dialog id="addTeacherDialog" class="m-auto w-[calc(100%-2rem)] max-h-[90vh] max-w-[700px] overflow-y-auto rounded-[26px] border-0 bg-white p-0 text-sm text-[#304538] shadow-2xl backdrop:bg-[#25392d]/40 backdrop:backdrop-blur-[5px]">
        <div class="flex items-start justify-between border-b border-[#edf1ee] px-6 py-5 sm:px-8">
            <div><h2 class="text-2xl font-bold tracking-tight">Tambah Guru</h2><p class="mt-1 text-sm text-[#829187]">Lengkapi identitas dan akun tenaga pengajar</p></div>
            <button type="button" data-close-teacher-modal aria-label="Tutup dialog" class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#f3f6f4] text-xl text-[#829187] hover:bg-[#e9efeb]">×</button>
        </div>
        <form method="POST" action="{{ route('admin.guru.simpan') }}">
            @csrf
            <input type="hidden" name="_form" value="add_teacher">
            <div class="grid gap-5 px-6 py-6 sm:grid-cols-2 sm:px-8">
                <label class="block font-semibold text-[#526258] sm:col-span-2">Nama Lengkap<input name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso, S.Pd." required autofocus class="mt-2 h-12 w-full rounded-xl border border-[#dfe8e2] px-4 font-normal outline-none placeholder:text-[#a0aaa3] focus:border-[#79a587] focus:ring-4 focus:ring-[#4B7D5C]/10">@error('name')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
                <label class="block font-semibold text-[#526258]">NIP<input name="nip" value="{{ old('nip') }}" placeholder="Masukkan NIP" required class="mt-2 h-12 w-full rounded-xl border border-[#dfe8e2] px-4 font-normal outline-none placeholder:text-[#a0aaa3] focus:border-[#79a587] focus:ring-4 focus:ring-[#4B7D5C]/10">@error('nip')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
                <label class="block font-semibold text-[#526258]">Email Sekolah<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@harapanbangsa.sch.id" required class="mt-2 h-12 w-full rounded-xl border border-[#dfe8e2] px-4 font-normal outline-none placeholder:text-[#a0aaa3] focus:border-[#79a587] focus:ring-4 focus:ring-[#4B7D5C]/10">@error('email')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
                <label class="block font-semibold text-[#526258]">Mata Pelajaran<select name="subject" required class="mt-2 h-12 w-full rounded-xl border border-[#dfe8e2] bg-white px-4 font-normal outline-none focus:border-[#79a587]">@foreach ($subjects as $subjectOption)<option value="{{ $subjectOption }}" @selected(old('subject', 'Matematika') === $subjectOption)>{{ $subjectOption }}</option>@endforeach</select>@error('subject')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
                <label class="block font-semibold text-[#526258]">Status Akun<select name="is_active" required class="mt-2 h-12 w-full rounded-xl border border-[#dfe8e2] bg-white px-4 font-normal outline-none focus:border-[#79a587]"><option value="1" @selected(old('is_active', '1') === '1')>Aktif</option><option value="0" @selected(old('is_active') === '0')>Diblokir</option></select>@error('is_active')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
            </div>
            <div class="flex justify-end gap-2 border-t border-[#edf1ee] bg-[#fcfdfc] px-6 py-4 sm:px-8">
                <button type="button" data-close-teacher-modal class="rounded-xl border border-[#dfe8e2] bg-white px-5 py-3 font-semibold text-[#526258] hover:bg-[#f8faf9]">Batal</button>
                <button type="submit" class="rounded-xl bg-[#4B7D5C] px-5 py-3 font-semibold text-white shadow-md transition hover:bg-[#3f6d4f]">✓ &nbsp; Simpan Guru</button>
            </div>
        </form>
    </dialog>
</section>

<script>
    const addTeacherDialog = document.getElementById('addTeacherDialog');
    document.querySelectorAll('[data-open-teacher-modal]').forEach((button) => {
        button.addEventListener('click', () => addTeacherDialog.showModal());
    });
    document.querySelectorAll('[data-close-teacher-modal]').forEach((button) => {
        button.addEventListener('click', () => addTeacherDialog.close());
    });
    addTeacherDialog.addEventListener('click', (event) => {
        if (event.target === addTeacherDialog) {
            addTeacherDialog.close();
        }
    });
    @if ($errors->any() && old('_form') === 'add_teacher')
        addTeacherDialog.showModal();
    @endif
</script>
@endsection