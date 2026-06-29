@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold">Daftar Cerita</h2>
                <p class="mt-1 text-sm text-slate-500">Kelola cerita Anda, lihat ringkasan, dan cetak dokumen dengan mudah.</p>
                <div class="mt-3 text-sm text-slate-600">Total cerita: <span class="font-semibold text-slate-900">{{ $stories->total() }}</span></div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('stories.export') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-slate-100 text-slate-800 hover:bg-slate-200">Cetak PDF</a>
                <a href="{{ route('stories.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Tambah Cerita</a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
        @if($stories->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-8 text-center text-slate-600">
                <p class="text-lg font-medium">Belum ada cerita.</p>
                <p class="mt-2 text-sm">Tambah cerita baru untuk mulai mengisi arsip Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold uppercase tracking-[0.02em] text-slate-600">Judul</th>
                            <th class="px-4 py-3 text-left font-semibold uppercase tracking-[0.02em] text-slate-600">Kategori</th>
                            <th class="px-4 py-3 text-left font-semibold uppercase tracking-[0.02em] text-slate-600">Tahun</th>
                            <th class="px-4 py-3 text-left font-semibold uppercase tracking-[0.02em] text-slate-600">Penulis</th>
                            <th class="px-4 py-3 text-left font-semibold uppercase tracking-[0.02em] text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($stories as $story)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-4">{{ $story->title }}</td>
                                <td class="px-4 py-4">{{ $story->category }}</td>
                                <td class="px-4 py-4">{{ $story->year }}</td>
                                <td class="px-4 py-4">{{ $story->user->name }}</td>
                                <td class="px-4 py-4 flex flex-wrap gap-2">
                                    <a href="{{ route('stories.edit', $story) }}" class="px-3 py-1 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100">Edit</a>
                                    <form method="POST" action="{{ route('stories.destroy', $story) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 rounded-md bg-rose-50 text-rose-700 border border-rose-100 hover:bg-rose-100">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $stories->links() }}</div>
        @endif
    </div>
</div>
@endsection
