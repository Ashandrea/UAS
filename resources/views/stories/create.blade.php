@extends('layouts.app')

@section('content')
<div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold">Tambah Cerita</h2>
        <p class="mt-2 text-sm text-slate-500">Isi informasi cerita secara lengkap agar mudah ditemukan dan dicetak.</p>
    </div>

    <form method="POST" action="{{ route('stories.store') }}" class="space-y-6">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="title" class="block text-sm font-semibold mb-2">Judul Cerita</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Legenda Sangkuriang" class="w-full rounded-2xl border border-slate-400 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold mb-2">Kategori</label>
                    <input id="category" type="text" name="category" value="{{ old('category') }}" required placeholder="Contoh: Legenda" class="w-full rounded-2xl border border-slate-400 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200" />
                </div>
                <div>
                    <label for="year" class="block text-sm font-semibold mb-2">Tahun</label>
                    <input id="year" type="number" name="year" value="{{ old('year', date('Y')) }}" min="1000" max="{{ date('Y') }}" required placeholder="2026" class="w-full rounded-2xl border border-slate-400 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200" />
                </div>
            </div>
        </div>

        <div>
            <label for="synopsis" class="block text-sm font-semibold mb-2">Ringkasan Cerita</label>
            <textarea id="synopsis" name="synopsis" rows="6" required maxlength="10000" placeholder="Tuliskan inti cerita dalam beberapa kalimat" class="w-full rounded-2xl border border-slate-400 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('synopsis') }}</textarea>
            <div class="mt-2 flex justify-between items-center">
                <p class="text-sm text-slate-500">Tuliskan ringkasan singkat yang mudah dipahami.</p>
                <p class="text-sm text-slate-500"><span id="charCount">0</span>/10000 karakter</p>
            </div>
        </div>
        <script>
            const synopsisField = document.getElementById('synopsis');
            const charCount = document.getElementById('charCount');
            
            function updateCharCount() {
                charCount.textContent = synopsisField.value.length;
                if (synopsisField.value.length >= 9000) {
                    charCount.classList.remove('text-slate-500');
                    charCount.classList.add('text-amber-600', 'font-semibold');
                } else {
                    charCount.classList.remove('text-amber-600', 'font-semibold');
                    charCount.classList.add('text-slate-500');
                }
            }
            
            synopsisField.addEventListener('input', updateCharCount);
            synopsisField.addEventListener('load', updateCharCount);
            updateCharCount();
        </script>

        <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Simpan Cerita</button>
            <a href="{{ route('stories.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
        </div>
    </form>
</div>
@endsection
