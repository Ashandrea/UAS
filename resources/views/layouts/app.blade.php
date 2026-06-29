<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Arsip Cerita') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
    <div class="min-h-screen">
        <div class="bg-white border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-slate-900 font-extrabold text-2xl">
                        <span class="text-indigo-600">Cerita</span>
                        <span class="text-slate-500 text-base">Arsip</span>
                    </a>
                    <p class="mt-1 text-sm text-slate-500">Simpan dan kelola cerita pahlawan dengan mudah.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @auth
                        <span class="text-sm text-slate-600">Halo, {{ auth()->user()->name }}</span>
                        <a href="{{ route('stories.index') }}" class="px-4 py-2 rounded-md text-sm bg-slate-100 text-slate-800 hover:bg-slate-200">Cerita</a>
                        <a href="{{ route('stories.create') }}" class="px-4 py-2 rounded-md text-sm bg-indigo-600 text-white hover:bg-indigo-700">Tambah</a>
                        <a href="{{ route('stories.export') }}" class="px-4 py-2 rounded-md text-sm bg-slate-100 text-slate-800 hover:bg-slate-200">Cetak PDF</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-md text-sm bg-red-50 border border-red-200 text-red-700 hover:bg-red-100">Keluar</button>
                        </form>
                    @else
                        <nav class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-md text-sm bg-indigo-600 text-white hover:bg-indigo-700">Masuk</a>
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-md text-sm bg-slate-100 text-slate-800 hover:bg-slate-200">Daftar</a>
                        </nav>
                    @endauth
                </div>
            </div>
        </div>

        <main class="max-w-6xl mx-auto px-4 py-8">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 shadow-sm" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 shadow-sm" role="alert">
                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
