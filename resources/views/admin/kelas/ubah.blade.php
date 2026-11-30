@extends('layout.aplikasi')

@section('content')
<section class="flex-1 overflow-y-auto bg-[#f3f7f5] p-5 text-sm sm:p-7">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.kelas.daftar') }}" class="text-sm font-semibold text-[#4B7D5C] hover:underline">← Kembali ke Data Kelas</a>
        <h1 class="mt-4 text-2xl font-bold text-[#304538]">Edit Kelas {{ $kelas->tingkat }} {{ $kelas->rombel }}</h1>
        <p class="mt-1 text-sm text-[#829187]">Perbarui informasi kelas, wali kelas, dan kehadiran.</p>
        <form method="POST" action="{{ route('admin.kelas.perbarui', $kelas) }}" class="mt-6 grid gap-4 rounded-2xl border border-[#e5ece7] bg-white p-5 sm:grid-cols-2 sm:p-7">
            @csrf
            @method('PUT')
            <label class="font-semibold text-[#526258]">Tingkat<select name="tingkat" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal">@foreach ($levels as $grade)<option value="{{ $grade }}" @selected(old('tingkat', $kelas->tingkat) === $grade)>Kelas {{ $grade }}</option>@endforeach</select>@error('tingkat')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
            <label class="font-semibold text-[#526258]">Rombel<select name="rombel" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal">@foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $section)<option value="{{ $section }}" @selected(old('rombel', $kelas->rombel) === $section)>{{ $section }}</option>@endforeach</select>@error('rombel')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
            <label class="font-semibold text-[#526258]">Ruang<input name="ruang" value="{{ old('ruang', $kelas->ruang) }}" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] px-3 font-normal">@error('ruang')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
            <label class="font-semibold text-[#526258]">Jumlah Siswa<input type="number" name="jumlah_siswa" value="{{ old('jumlah_siswa', $kelas->jumlah_siswa) }}" min="0" max="100" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] px-3 font-normal">@error('jumlah_siswa')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
            <label class="font-semibold text-[#526258]">Wali Kelas<select name="wali_kelas_id" class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal"><option value="">Belum ditentukan</option>@foreach ($teachers as $teacher)<option value="{{ $teacher->id }}" @selected((string) old('wali_kelas_id', $kelas->wali_kelas_id) === (string) $teacher->id)>{{ $teacher->name }}</option>@endforeach</select>@error('wali_kelas_id')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
            <label class="font-semibold text-[#526258]">Kehadiran Bulan Ini (%)<input type="number" name="kehadiran_bulanan" value="{{ old('kehadiran_bulanan', $kelas->kehadiran_bulanan) }}" min="0" max="100" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] px-3 font-normal">@error('kehadiran_bulanan')<span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
            <div class="flex justify-end gap-2 pt-3 sm:col-span-2"><a href="{{ route('admin.kelas.daftar') }}" class="rounded-xl border border-[#dfe8e2] bg-white px-5 py-3 font-semibold text-[#526258]">Batal</a><button type="submit" class="rounded-xl bg-[#4B7D5C] px-5 py-3 font-semibold text-white hover:bg-[#3f6d4f]">Simpan Perubahan</button></div>
        </form>
    </div>
</section>
@endsection
