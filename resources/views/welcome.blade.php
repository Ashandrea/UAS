@extends('layouts.app')

@section('content')
<div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] items-center">
    <div class="rounded-4xl border border-slate-200 bg-white p-10 shadow-xl">
        <p class="text-sm uppercase tracking-[0.24em] text-indigo-600">Aplikasi Arsip Cerita</p>
        <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900">Kelola cerita pahlawan dan warisan daerah dengan jelas.</h1>
        <p class="mt-5 text-base leading-7 text-slate-600">Simpan cerita baru, edit detail penting, dan cetak laporan cerita tanpa ribet. Semua data ditampilkan rapi agar mudah digunakan setiap hari.</p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Masuk</a>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm text-slate-700 hover:bg-slate-50">Daftar</a>
        </div>
    </div>

    <div class="space-y-4">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
            <p class="font-semibold text-slate-900">Fitur utama</p>
            <ul class="mt-4 space-y-3 text-slate-600">
                <li>• Buat dan simpan cerita baru dengan mudah</li>
                <li>• Kelola kategori, wilayah, dan tahun cerita</li>
                <li>• Cetak laporan PDF untuk dokumentasi</li>
            </ul>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
            <p class="font-semibold text-slate-900">Tampilan ramah pengguna</p>
            <p class="mt-3 text-sm text-slate-600">Desain jelas dengan spasi lebar, kontras tinggi, dan tombol yang mudah dilihat.</p>
        </div>
    </div>
</div>
@endsection
