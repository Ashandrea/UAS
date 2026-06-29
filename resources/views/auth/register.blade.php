@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto rounded-4xl border border-slate-200 bg-white p-8 shadow-xl">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold">Daftar Akun Baru</h2>
        <p class="mt-2 text-sm text-slate-500">Buat akun untuk mulai menyimpan cerita dan mengelola arsip Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold mb-2">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap" class="w-full rounded-2xl border border-slate-400 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200" />
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@contoh.com" class="w-full rounded-2xl border border-slate-400 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200" />
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold mb-2">Kata sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-2xl border border-slate-400 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold mb-2">Konfirmasi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" class="w-full rounded-2xl border border-slate-400 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200" />
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Daftar</button>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm text-slate-700 hover:bg-slate-50">Sudah punya akun?</a>
        </div>
    </form>
</div>
@endsection
