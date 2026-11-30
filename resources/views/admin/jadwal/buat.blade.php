@extends('layout.aplikasi')

@section('content')
<section class="flex-1 overflow-y-auto bg-[#f3f7f5] p-5 text-sm sm:p-7">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.jadwal.daftar') }}" class="text-sm font-semibold text-[#4B7D5C] hover:underline">&larr;
            Kembali ke Kelola Jadwal
        </a>
        <h1 class="mt-4 text-2xl font-bold text-[#304538]">Tambah Jadwal</h1>
        <p class="mt-1 text-sm text-[#829187]">Pilih kelas, guru, mata pelajaran, dan waktu mengajar.</p>
        @if ($classes->isEmpty())
        <p class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-800">
            Tambahkan Data Kelas terlebih dahulu sebelum membuat jadwal.</p>

        @endif
        <form method="POST" action="{{ route('admin.jadwal.simpan') }}"
            class="mt-6 grid gap-4 rounded-2xl border border-[#e5ece7] bg-white p-5 sm:grid-cols-2 sm:p-7">@csrf
            @include('admin.jadwal.formulir', ['jadwal' => null])
            <div class="flex justify-end gap-2 pt-3 sm:col-span-2">
                <a href="{{ route('admin.jadwal.daftar') }}"
                    class="rounded-xl border border-[#dfe8e2] px-5 py-3 font-semibold text-[#526258]">Batal
                </a>
                <button type="submit" @disabled($classes->isEmpty()) class="rounded-xl bg-[#4B7D5C] px-5 py-3
                    font-semibold
                    text-white hover:bg-[#3f6d4f] disabled:cursor-not-allowed disabled:opacity-50">Simpan
                    Jadwal
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
