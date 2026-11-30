


<label class="block font-semibold text-[#526258]">
    Kelas
    <select name="kelas_id" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal">
        <option value="">Pilih kelas</option>
        @foreach ($classes as $kelas)
            <option value="{{ $kelas->id }}" @selected((string) old('kelas_id', $jadwal?->kelas_id) === (string) $kelas->id)>
                Kelas {{ $kelas->tingkat }} {{ $kelas->rombel }}
            </option>
        @endforeach
    </select>
    @error('kelas_id')
        <span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>
    @enderror
</label>

<label class="block font-semibold text-[#526258]">
    Guru
    <select name="guru_id" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal">
        <option value="">Pilih guru</option>
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected((string) old('guru_id', $jadwal?->guru_id) === (string) $teacher->id)>
                {{ $teacher->name }}
            </option>
        @endforeach
    </select>
    @error('guru_id')
        <span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>
    @enderror
</label>

<label class="block font-semibold text-[#526258]">
    Mata Pelajaran
    <select name="mata_pelajaran" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal">
        <option value="">Pilih mata pelajaran</option>
        @foreach ($subjects as $subject)
            <option value="{{ $subject }}" @selected(old('mata_pelajaran', $jadwal?->mata_pelajaran) === $subject)>
                {{ $subject }}
            </option>
        @endforeach
    </select>
    @error('mata_pelajaran')
        <span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>
    @enderror
</label>

<label class="block font-semibold text-[#526258]">
    Hari
    <select name="hari" required class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 font-normal">
        <option value="">Pilih hari</option>
        @foreach ($days as $day)
            <option value="{{ $day }}" @selected(old('hari', $jadwal?->hari) === $day)>
                {{ $day }}
            </option>
        @endforeach
    </select>
    @error('hari')
        <span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>
    @enderror
</label>

<label class="block font-semibold text-[#526258]">
    Jam Mulai
    <input
        type="time"
        name="jam_mulai"
        value="{{ old('jam_mulai', $jadwal?->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '') }}"
        required
        class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] px-3 font-normal"
    >
    @error('jam_mulai')
        <span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>
    @enderror
</label>

<label class="block font-semibold text-[#526258]">
    Jam Selesai
    <input
        type="time"
        name="jam_selesai"
        value="{{ old('jam_selesai', $jadwal?->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : '') }}"
        required
        class="mt-2 h-11 w-full rounded-xl border border-[#dfe8e2] px-3 font-normal"
    >
    @error('jam_selesai')
        <span class="mt-1 block text-xs font-normal text-red-600">{{ $message }}</span>
    @enderror
</label>
