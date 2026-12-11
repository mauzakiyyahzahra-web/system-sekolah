@extends('layout.aplikasi')

@section('content')
<main class="relative flex min-h-[calc(100vh-64px)] items-center justify-center overflow-hidden bg-[#F3F7F5] px-5 py-12 sm:px-8">
    <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#E9AC38]/10 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -left-24 h-80 w-80 rounded-full bg-[#4B7D5C]/10 blur-3xl"></div>

    <section class="relative w-full max-w-lg overflow-hidden rounded-3xl border border-[#E4ECE6] bg-white shadow-[0_24px_70px_rgba(41,67,51,0.10)]">
        <div class="h-2 bg-gradient-to-r from-[#315D43] via-[#4B7D5C] to-[#E9AC38]"></div>
        <div class="p-7 sm:p-10">
            <a href="{{ route('login') }}" class="mb-9 inline-flex items-center gap-2 text-sm font-semibold text-[#4B7D5C] transition hover:text-[#315D43]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                Kembali ke halaman masuk
            </a>

            <div class="mb-8 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EDF4EF] text-[#3F7252]">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3" stroke-linecap="round"/></svg>
            </div>

            <p class="mb-3 text-xs font-bold tracking-[0.18em] text-[#4B7D5C]">KEAMANAN AKUN</p>
            <h1 class="text-3xl font-extrabold tracking-tight text-[#193A2B] sm:text-4xl">Buat password baru</h1>
            <p class="mt-3 text-sm leading-6 text-[#6B7C70]">Pilih password baru yang kuat untuk melindungi akun sekolah Anda.</p>

            <form class="mt-8 space-y-5" method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#334A3B]">Alamat email</label>
                    <div class="flex h-12 items-center gap-3 rounded-xl border border-[#DCE6DF] bg-[#FBFCFB] px-4 transition focus-within:border-[#79A587] focus-within:ring-4 focus-within:ring-[#4B7D5C]/10">
                        <svg class="h-5 w-5 shrink-0 text-[#8A9B90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus placeholder="nama@harapanbangsa.sch.id" class="w-full border-0 bg-transparent text-sm text-[#334A3B] outline-none placeholder:text-[#A0ADA4]">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#334A3B]">Password baru</label>
                    <div class="flex h-12 items-center gap-3 rounded-xl border border-[#DCE6DF] bg-[#FBFCFB] px-4 transition focus-within:border-[#79A587] focus-within:ring-4 focus-within:ring-[#4B7D5C]/10">
                        <svg class="h-5 w-5 shrink-0 text-[#8A9B90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" stroke-linecap="round"/></svg>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Masukkan password baru" class="w-full border-0 bg-transparent text-sm text-[#334A3B] outline-none placeholder:text-[#A0ADA4]">
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password-confirm" class="mb-2 block text-sm font-semibold text-[#334A3B]">Konfirmasi password baru</label>
                    <div class="flex h-12 items-center gap-3 rounded-xl border border-[#DCE6DF] bg-[#FBFCFB] px-4 transition focus-within:border-[#79A587] focus-within:ring-4 focus-within:ring-[#4B7D5C]/10">
                        <svg class="h-5 w-5 shrink-0 text-[#8A9B90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" stroke-linecap="round"/></svg>
                        <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password baru" class="w-full border-0 bg-transparent text-sm text-[#334A3B] outline-none placeholder:text-[#A0ADA4]">
                    </div>
                </div>

                <button type="submit" class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#4B7D5C] px-5 py-3 text-sm font-semibold text-white shadow-md shadow-[#4B7D5C]/15 transition hover:bg-[#315D43] focus:outline-none focus:ring-4 focus:ring-[#4B7D5C]/20">
                    Simpan password baru
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>

            <div class="mt-7 flex items-start gap-3 rounded-xl bg-[#F3F7F5] px-4 py-3.5">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#718B7A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z"/><path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <p class="text-xs leading-5 text-[#74877B]">Gunakan password yang kuat dan jangan membagikannya kepada orang lain.</p>
            </div>
        </div>
    </section>
</main>
@endsection
