@extends('layout.aplikasi')

@section('content')
    <main class="flex-1 min-w-0 p-6 sm:p-8">
        <div class="mx-auto max-w-6xl space-y-6">
            <header>
                <p class="text-sm font-medium text-green-700">Kehadiran Guru</p>
                <h1 class="mt-1 text-2xl font-bold text-gray-900">Absensi Saya</h1>
                <p class="mt-2 text-sm text-gray-500">Catat kehadiran hari ini dan lihat riwayat absensi Anda.</p>
            </header>

            @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <section class="flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-gray-900">Absensi hari ini</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ \Illuminate\Support\Carbon::parse($today)->translatedFormat('l, d F Y') }}</p>
                </div>
                <form method="POST" action="{{ route('guru.absensi.simpan') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                        Catat Kehadiran
                    </button>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="font-semibold text-gray-900">Riwayat Absensi</h2>
                    <p class="mt-1 text-sm text-gray-500">Daftar kehadiran yang sudah tercatat.</p>
                </div>

                <form method="GET" action="{{ route('guru.absensi.daftar') }}" class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-end">
                    <div>
                        <label for="q" class="mb-1 block text-sm font-medium text-gray-700">Cari berdasarkan tanggal</label>
                        <input id="q" name="q" type="date" value="{{ request('q') }}" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-600 focus:ring-green-600">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Cari</button>
                        @if (request()->filled('q'))
                            <a href="{{ route('guru.absensi.daftar') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">Tanggal</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Waktu Check-in</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($records as $record)
                                <tr class="text-gray-700">
                                    <td class="whitespace-nowrap px-5 py-4">{{ $record->attendance_date->translatedFormat('l, d F Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">{{ $record->checked_in_at?->format('H:i') ?? '—' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">{{ ucfirst($record->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-10 text-center text-gray-500">Belum ada data absensi untuk tanggal tersebut.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($records->hasPages())
                    <div class="border-t border-gray-100 px-5 py-4">{{ $records->links() }}</div>
                @endif
            </section>
        </div>
    </main>
@endsection
