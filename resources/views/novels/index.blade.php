@extends('layouts.app')

@section('title', 'Daftar Novel - NovelKu')

@section('content')
<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
    <div class="max-w-2xl">
        <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Perpustakaan NovelKu</p>
        <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950">Temukan novel favoritmu</h1>
    </div>

    <form method="GET" action="{{ route('novels.index') }}" class="mt-8 grid gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_220px_auto]">
        <label class="relative">
            <span class="sr-only">Cari judul atau penulis</span>
            <svg class="absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
            </svg>
            <input type="search" name="search" value="{{ request('search') }}" class="field-input pl-12" placeholder="Cari judul atau penulis">
        </label>
        <label>
            <span class="sr-only">Kategori</span>
            <select name="category" class="field-input">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="primary-button">Cari Novel</button>
    </form>

    <div class="mt-8 flex items-center justify-between">
        <p class="text-sm text-slate-500"><strong class="text-slate-900">{{ $novels->count() }}</strong> novel ditemukan</p>
        @if(request('search') || request('category'))
            <a href="{{ route('novels.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">Reset filter</a>
        @endif
    </div>

    <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($novels as $novel)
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
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ $novel->category->name }}</span>
                        <h2 class="mt-4 text-xl font-black text-slate-950">{{ $novel->title }}</h2>
                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">{{ $novel->synopsis }}</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-sm text-slate-500">oleh {{ $novel->author }}</span>
                            <span class="text-sm font-bold text-indigo-600">Baca &rarr;</span>
                        </div>
                    </div>
                </a>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-white p-12 text-center">
                <h2 class="text-lg font-bold text-slate-900">Novel tidak ditemukan</h2>
                <p class="mt-2 text-sm text-slate-500">Coba kata kunci atau kategori yang berbeda.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
