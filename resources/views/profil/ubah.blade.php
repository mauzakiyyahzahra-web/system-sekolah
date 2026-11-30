@extends('layout.aplikasi')

@section('content')
<section class="flex-1 overflow-y-auto bg-[#f3f7f5] p-5 text-sm sm:p-7">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-5">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#304538]">Profil Saya</h1>
            <p class="mt-1 text-sm text-[#829187]">Kelola informasi pribadi dan keamanan akun Anda.</p>
        </div>

        @if (session('status'))
            <p role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('profil.perbarui') }}" enctype="multipart/form-data" class="grid items-stretch gap-4 xl:grid-cols-[280px_minmax(0,1fr)]">
            @csrf
            @method('PUT')

            <aside class="rounded-2xl border border-[#e5ece7] bg-white p-5 shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
                <div class="flex flex-col items-center text-center">
                    <div class="relative">
                        @if ($user->profile_photo_path)
                            <img id="profilePhotoPreview" src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="Foto profil {{ $user->name }}" class="h-24 w-24 rounded-[28px] object-cover">
                        @else
                            <div id="profilePhotoInitials" class="flex h-24 w-24 items-center justify-center rounded-[28px] bg-[#dcebe1] text-2xl font-bold text-[#4B7D5C]">{{ collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}</div>
                            <img id="profilePhotoPreview" alt="Pratinjau foto profil" class="hidden h-24 w-24 rounded-[28px] object-cover">
                        @endif
                        @if ($user->profile_photo_path)
                            <div id="profilePhotoInitials" class="hidden"></div>
                        @endif
                        <label for="photo" title="Pilih foto profil" class="absolute -bottom-1 -right-1 flex h-8 w-8 cursor-pointer items-center justify-center rounded-xl border-2 border-white bg-[#4B7D5C] text-white shadow-sm hover:bg-[#3f6d4f]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8h3l2-3h6l2 3h3a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2Z"/><circle cx="12" cy="13" r="3"/></svg>
                        </label>
                    </div>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                    <p class="mt-4 text-base font-bold text-[#304538]">{{ $user->name }}</p>
                    <p class="mt-1 text-xs text-[#829187]">{{ $user->isGuru() ? ($user->subject ?? '-') : 'Administrator' }}</p>
                    <span class="mt-2 rounded-full bg-[#e8f2eb] px-3 py-1 text-[10px] font-semibold text-[#39764d]">{{ $user->isGuru() ? ($user->is_active ? 'Guru Aktif' : 'Akun Dinonaktifkan') : 'Administrator Aktif' }}</span>
                    @error('photo')<span class="mt-2 text-xs text-red-600">{{ $message }}</span>@enderror
                    <p class="mt-2 text-[10px] text-[#9aa59e]">JPG, PNG, atau WEBP &middot; Maks. 2 MB</p>
                </div>

                <div class="my-5 border-t border-[#edf1ee]"></div>
                <dl class="space-y-3 text-[11px]">
                    <div class="flex items-center justify-between gap-3"><dt class="text-[#91a097]">Bergabung</dt><dd class="font-semibold text-[#526258]">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</dd></div>
                    @if ($user->isGuru())
                        <div class="flex items-center justify-between gap-3"><dt class="text-[#91a097]">Wali Kelas</dt><dd class="font-semibold text-[#526258]">{{ $homeroomClass ? $homeroomClass->tingkat.' '.$homeroomClass->rombel : '-' }}</dd></div>
                        <div class="flex items-center justify-between gap-3"><dt class="text-[#91a097]">Jadwal aktif</dt><dd class="font-semibold text-[#526258]">{{ $activeScheduleCount }} sesi</dd></div>
                    @endif
                </dl>
            </aside>

            <div class="flex min-w-0 flex-col gap-4">
                <section class="rounded-2xl border border-[#e5ece7] bg-white p-5 shadow-[0_8px_28px_rgba(36,59,47,0.04)] sm:p-6">
                    <div class="mb-5"><h2 class="text-sm font-bold text-[#304538]">Informasi Pribadi</h2><p class="mt-1 text-[10px] text-[#91a097]">Pastikan data Anda selalu sesuai dan terbaru.</p></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block text-[11px] font-semibold text-[#526258]">Nama Lengkap<input name="name" value="{{ old('name', $user->name) }}" required class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] px-3 text-xs font-normal text-[#526258] outline-none focus:border-[#79a587] focus:ring-2 focus:ring-[#4B7D5C]/10">@error('name')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror</label>
                        <label class="block text-[11px] font-semibold text-[#526258]">NIP<input value="{{ $user->nip ?? '-' }}" readonly class="mt-2 h-10 w-full cursor-not-allowed rounded-xl border border-[#dfe8e2] bg-[#f1f4f2] px-3 text-xs font-normal text-[#718077]"></label>
                        <label class="block text-[11px] font-semibold text-[#526258]">Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] px-3 text-xs font-normal text-[#526258] outline-none focus:border-[#79a587] focus:ring-2 focus:ring-[#4B7D5C]/10">@error('email')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror</label>
                        <label class="block text-[11px] font-semibold text-[#526258]">Nomor Telepon<input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xx xxxx xxxx" class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] px-3 text-xs font-normal text-[#526258] outline-none focus:border-[#79a587] focus:ring-2 focus:ring-[#4B7D5C]/10">@error('phone')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror</label>
                        @if ($user->isGuru())
                            <label class="block text-[11px] font-semibold text-[#526258] sm:col-span-2">Mata Pelajaran<select name="subject" required class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 text-xs font-normal text-[#526258] outline-none focus:border-[#79a587]">@foreach ($subjects as $subject)<option value="{{ $subject }}" @selected(old('subject', $user->subject) === $subject)>{{ $subject }}</option>@endforeach</select>@error('subject')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror</label>
                        @endif
                    </div>
                </section>

                <section class="rounded-2xl border border-[#e5ece7] bg-white p-5 shadow-[0_8px_28px_rgba(36,59,47,0.04)] sm:p-6">
                    <div class="mb-5"><h2 class="text-sm font-bold text-[#304538]">Ubah Password</h2><p class="mt-1 text-[10px] text-[#91a097]">Kosongkan jika tidak ingin mengubah password.</p></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block text-[11px] font-semibold text-[#526258]">Password Saat Ini<input type="password" name="current_password" autocomplete="current-password" class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] px-3 text-xs font-normal outline-none focus:border-[#79a587]">@error('current_password')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror</label>
                        <label class="block text-[11px] font-semibold text-[#526258]">Password Baru<input type="password" name="new_password" autocomplete="new-password" minlength="8" class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] px-3 text-xs font-normal outline-none focus:border-[#79a587]">@error('new_password')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror</label>
                        <label class="block text-[11px] font-semibold text-[#526258] sm:col-span-2">Konfirmasi Password Baru<input type="password" name="new_password_confirmation" autocomplete="new-password" minlength="8" class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] px-3 text-xs font-normal outline-none focus:border-[#79a587]"></label>
                    </div>
                </section>

                <div class="flex justify-end"><button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-[#4B7D5C] px-5 py-3 text-xs font-semibold text-white shadow-[0_5px_12px_rgba(75,125,92,0.18)] transition hover:bg-[#3f6d4f]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>Simpan Perubahan</button></div>
            </div>
        </form>
    </div>
</section>

<script>
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('profilePhotoPreview');
    const initialsFallback = document.getElementById('profilePhotoInitials');

    photoInput.addEventListener('change', () => {
        const [photo] = photoInput.files;
        if (!photo) {
            return;
        }

        photoPreview.src = URL.createObjectURL(photo);
        photoPreview.classList.remove('hidden');
        initialsFallback?.classList.add('hidden');
    });
</script>
@endsection