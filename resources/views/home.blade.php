@extends('layouts.app')

@section('title', 'NovelKu - Temukan Cerita Favoritmu')

@section('content')
<section class="relative overflow-hidden border-b border-stone-200 bg-white">
    <div class="absolute inset-y-0 right-0 w-1/2 bg-gradient-to-bl from-indigo-100 via-violet-50 to-transparent opacity-80"></div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-5 py-16 lg:grid-cols-[1.15fr_0.85fr] lg:px-8 lg:py-24">
        <div class="max-w-2xl">
            <span class="inline-flex rounded-full border border-indigo-100 bg-indigo-50 px-4 py-2 text-xs font-bold uppercase tracking-widest text-indigo-700">Ruang baca untuk semua</span>
            <h1 class="mt-6 text-5xl font-black leading-[1.05] tracking-tight text-slate-950 sm:text-6xl">
                Temukan cerita yang <span class="text-indigo-600">membawa kamu pergi.</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                Jelajahi novel pilihan dari berbagai genre dan temukan dunia baru, satu halaman demi satu halaman.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('novels.index') }}" class="primary-button">Mulai Membaca</a>
                @if($continueReading)
                    <a href="{{ route('novels.show', $continueReading) }}" class="secondary-button">
                        Lanjutkan: {{ $continueReading->title }}
                    </a>
                @endif
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.novels.create') }}" class="secondary-button">Tambah Novel</a>
                    @endif
                @endauth
            </div>
        </div>
        <div class="hidden justify-end lg:flex">
            <div class="relative h-[360px] w-[310px]">
                <div class="absolute right-0 top-0 h-72 w-52 rotate-6 rounded-[2rem] bg-gradient-to-br from-violet-500 to-indigo-700 shadow-2xl"></div>
                <div class="absolute bottom-0 left-0 h-72 w-52 -rotate-6 rounded-[2rem] border border-white/70 bg-white p-5 shadow-2xl">
                    <div class="h-full rounded-[1.25rem] bg-gradient-to-br from-amber-100 to-orange-200 p-5">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-orange-800">NovelKu</span>
                        <div class="mt-20 text-2xl font-black leading-tight text-slate-900">Cerita Baru<br>Menanti</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@foreach($categories as $category)
    <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Genre novel</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950">{{ $category->name }}</h2>
            </div>
            <a href="{{ route('novels.index', ['category' => $category->id]) }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">
                Lihat semua ({{ $category->novels_count }}) &rarr;
            </a>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($category->novels as $novel)
                <article class="novel-card group">
                    <a href="{{ route('novels.show', $novel) }}" class="block">
                        @if($novel->cover)
                            <img src="{{ $novel->cover }}" alt="Cover {{ $novel->title }}" class="h-64 w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                        @else
                            <div class="grid h-64 place-items-center bg-gradient-to-br from-indigo-500 to-violet-700 p-8 text-center">
                                <span class="text-2xl font-black leading-tight text-white">{{ $novel->title }}</span>
                            </div>
                        @endif
                        <div class="p-5">
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ $category->name }}</span>
                            <h3 class="mt-4 text-xl font-black text-slate-950">{{ $novel->title }}</h3>
                            <p class="mt-2 text-sm text-slate-500">oleh {{ $novel->author }}</p>
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center text-slate-500">
                    Belum ada novel pada kategori ini.
                </div>
            @endforelse
        </div>
    </section>
@endforeach
@endsection
