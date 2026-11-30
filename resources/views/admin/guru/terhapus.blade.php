@extends('layout.aplikasi')
@section('content')
<section class="flex-1 p-6 text-sm"><div class="mb-4 flex items-center justify-between"><h1 class="text-xl font-bold">Akun Guru Terhapus</h1><a href="{{ route('admin.guru.daftar') }}" class="text-green-700 underline">Kembali ke data guru</a></div>
@if(session('status'))<p class="mb-4 rounded-lg bg-green-50 p-3 text-green-800">{{ session('status') }}</p>@endif
<div class="overflow-x-auto rounded-xl border bg-white"><table class="w-full text-left"><thead class="bg-gray-50"><tr><th class="p-3">Nama</th><th class="p-3">Email</th><th class="p-3">Dihapus</th><th class="p-3">Aksi</th></tr></thead><tbody>
@forelse($gurus as $guru)<tr class="border-t"><td class="p-3">{{ $guru->name }}</td><td class="p-3">{{ $guru->email }}</td><td class="p-3">{{ $guru->deleted_at->format('d/m/Y H:i') }}</td><td class="p-3"><form method="POST" action="{{ route('admin.guru.pulihkan', $guru->id) }}">@csrf @method('PATCH')<button class="text-green-700 underline">Pulihkan</button></form></td></tr>@empty<tr><td colspan="4" class="p-6 text-center text-gray-500">Tidak ada akun terhapus.</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $gurus->links() }}</div></section>
@endsection
