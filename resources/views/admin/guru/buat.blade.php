@extends('layout.aplikasi')
@section('content')
<section class="flex-1 p-6 text-sm"><h1 class="mb-5 text-xl font-bold">Buat Akun Guru</h1>
<form method="POST" action="{{ route('admin.guru.simpan') }}" class="max-w-xl space-y-4 rounded-xl border bg-white p-5">@csrf
@include('admin.guru.formulir', ['guru' => null])
<button class="rounded-lg bg-[#4B7D5C] px-4 py-2 font-semibold text-white">Simpan akun</button><a href="{{ route('admin.guru.daftar') }}" class="ml-3 text-gray-600">Batal</a></form></section>
@endsection
