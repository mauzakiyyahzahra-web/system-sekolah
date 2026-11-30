@extends('layout.aplikasi')

@section('content')
<section class="flex-1 overflow-y-auto bg-[#f3f7f5] p-5 text-sm sm:p-7">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#304538]">Data Kelas</h1>
                <p class="mt-1 text-sm text-[#829187]">Ringkasan kelas aktif, wali kelas, dan tingkat kehadiran siswa.</p>
            </div>
            <button type="button" data-open-class-modal class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#4B7D5C] px-4 font-semibold text-white shadow-[0_5px_12px_rgba(75,125,92,0.18)] transition hover:bg-[#3f6d4f]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                Tambah Kelas
            </button>
        </div>

        @if (session('status'))
            <p role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">{{ session('status') }}</p>
        @endif

        <nav aria-label="Filter tingkat kelas" class="flex w-fit flex-wrap gap-1 rounded-xl border border-[#e5ece7] bg-white p-1.5 shadow-sm">
            <a href="{{ route('admin.kelas.daftar') }}" @class(['rounded-lg px-3 py-2 text-xs font-semibold transition', 'bg-[#4B7D5C] text-white' => $level === '', 'text-[#64756a] hover:bg-[#f3f7f5]' => $level !== ''])>Semua Kelas <span class="ml-1 opacity-75">{{ $classCounts->sum() }}</span></a>
            @foreach ($levels as $grade)
                <a href="{{ route('admin.kelas.daftar', ['tingkat' => $grade]) }}" @class(['rounded-lg px-3 py-2 text-xs font-semibold transition', 'bg-[#4B7D5C] text-white' => $level === $grade, 'text-[#64756a] hover:bg-[#f3f7f5]' => $level !== $grade])>Kelas {{ $grade }} <span class="ml-1 opacity-75">{{ $classCounts->get($grade, 0) }}</span></a>
            @endforeach
        </nav>

        @if ($classes->isEmpty())
            <div class="rounded-2xl border border-[#e5ece7] bg-white px-6 py-16 text-center shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#e8f0eb] text-[#4B7D5C]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18v14H3zM3 10h18M9 5v14"/></svg>
                </div>
                <h2 class="mt-4 font-semibold text-[#304538]">Belum ada kelas di tingkat ini</h2>
                <p class="mt-1 text-sm text-[#829187]">Tambahkan kelas untuk mulai mengelola wali kelas dan ringkasannya.</p>
                <button type="button" data-open-class-modal class="mt-5 rounded-xl bg-[#4B7D5C] px-4 py-2.5 font-semibold text-white hover:bg-[#3f6d4f]">Tambah Kelas</button>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                @foreach ($classes as $kelas)
                    <article class="rounded-2xl border border-[#e5ece7] bg-white p-4 shadow-[0_8px_28px_rgba(36,59,47,0.04)] transition hover:-translate-y-0.5 hover:shadow-[0_12px_32px_rgba(36,59,47,0.08)]">
                        <div class="flex items-start justify-between">
                            @if ($loop->even)
                                <span class="flex h-10 min-w-10 items-center justify-center rounded-xl bg-[#e4f0e8] px-2 text-xs font-bold text-[#4B7D5C]">{{ $kelas->tingkat }} {{ $kelas->rombel }}</span>
                            @else
                                <span class="flex h-10 min-w-10 items-center justify-center rounded-xl bg-[#fff0d8] px-2 text-xs font-bold text-[#bc760e]">{{ $kelas->tingkat }} {{ $kelas->rombel }}</span>
                            @endif
                            <a href="{{ route('admin.kelas.ubah', $kelas) }}" aria-label="Edit Kelas {{ $kelas->tingkat }} {{ $kelas->rombel }}" title="Edit kelas" class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#f1f4f2] text-[#718077] transition hover:bg-[#e8f0eb] hover:text-[#426d50]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/></svg>
                            </a>
                        </div>
                        <h2 class="mt-3 text-base font-bold text-[#304538]">Kelas {{ $kelas->tingkat }} {{ $kelas->rombel }}</h2>
                        <p class="mt-1 text-xs text-[#829187]">{{ $kelas->jumlah_siswa }} siswa <span class="px-1">&middot;</span> Ruang {{ $kelas->ruang }}</p>
                        <div class="my-4 border-t border-[#edf1ee]"></div>
                        <p class="text-[10px] font-medium uppercase tracking-wide text-[#9aa59e]">Wali Kelas</p>
                        <p class="mt-1 text-sm font-semibold text-[#304538]">{{ $kelas->waliKelas?->name ?? 'Belum ditentukan' }}</p>
                        <div class="mt-4 flex items-center justify-between rounded-xl bg-[#f3f7f5] px-3 py-2.5">
                            <span class="text-[10px] text-[#829187]">Kehadiran bulan ini</span>
                            <span class="text-xs font-bold text-[#39764d]">{{ $kelas->kehadiran_bulanan }}%</span>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <dialog id="addClassDialog" class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-[680px] overflow-y-auto rounded-[26px] border-0 bg-white p-0 text-sm text-[#304538] shadow-2xl backdrop:bg-[#25392d]/40 backdrop:backdrop-blur-[5px]">
        <div class="flex items-start justify-between border-b border-[#edf1ee] px-6 py-5 sm:px-8">
            <div><h2 class="text-2xl font-bold tracking-tight">Tambah Kelas</h2><p class="mt-1 text-sm text-[#829187]">Lengkapi informasi kelas baru.</p></div>
            <button type="button" data-close-class-modal aria-label="Tutup dialog" class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#f3f6f4] text-xl text-[#829187] hover:bg-[#e9efeb]">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.kelas.simpan') }}">
            @csrf
            <input type="hidden" name="_form" value="create_class">
            <div class="grid gap-4 px-6 py-6 sm:grid-cols-2 sm:px-8">
                <label class="block font-semibold text-[#526258]">
                    Nama Kelas
                    <select name="nama_kelas" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal focus:border-[#79a587]">
                        <option value="">Pilih nama kelas</option>
                        @foreach ($classOptions as $classOption)
                            <option value="{{ $classOption['name'] }}" @disabled($classOption['exists']) @selected(old('nama_kelas') === $classOption['name'])>
                                Kelas {{ $classOption['name'] }}{{ $classOption['exists'] ? ' (sudah terdaftar)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('nama_kelas')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="block font-semibold text-[#526258]">
                    Jumlah Siswa
                    <input type="number" name="jumlah_siswa" value="{{ old('jumlah_siswa') }}" placeholder="32" min="0" max="100" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] px-3 font-normal outline-none focus:border-[#79a587]">
                    @error('jumlah_siswa')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="block font-semibold text-[#526258]">
                    Wali Kelas
                    <select name="wali_kelas_id" class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal focus:border-[#79a587]">
                        <option value="">Pilih wali kelas</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) old('wali_kelas_id', $teachers->first()?->id) === (string) $teacher->id)>{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                    @error('wali_kelas_id')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="block font-semibold text-[#526258]">
                    Ruangan
                    <input type="text" name="ruang" value="{{ old('ruang') }}" placeholder="Contoh: Ruang 204" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] px-3 font-normal outline-none focus:border-[#79a587]">
                    @error('ruang')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-[#edf1ee] bg-[#fcfdfc] px-6 py-4 sm:px-8"><button type="button" data-close-class-modal class="rounded-xl border border-[#dfe8e2] bg-white px-5 py-3 font-semibold text-[#526258] hover:bg-[#f8faf9]">Batal</button><button type="submit" class="rounded-xl bg-[#4B7D5C] px-5 py-3 font-semibold text-white shadow-md transition hover:bg-[#3f6d4f]">Simpan Kelas</button></div>
        </form>
    </dialog>
</section>

<script>
    const addClassDialog = document.getElementById('addClassDialog');
    document.querySelectorAll('[data-open-class-modal]').forEach((button) => button.addEventListener('click', () => addClassDialog.showModal()));
    document.querySelectorAll('[data-close-class-modal]').forEach((button) => button.addEventListener('click', () => addClassDialog.close()));
    addClassDialog.addEventListener('click', (event) => {
        if (event.target === addClassDialog) {
            addClassDialog.close();
        }
    });
    @if ($errors->any() && old('_form') === 'create_class')
        addClassDialog.showModal();
    @endif
</script>
@endsection



