@extends('layouts.app')

@section('title', 'Riwayat Membaca - NovelKu')

@section('content')
<section class="mx-auto max-w-5xl px-5 py-12 lg:px-8">
    <div class="max-w-2xl">
        <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Perjalanan Membaca</p>
        <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950">Riwayat Membaca</h1>
        <p class="mt-3 text-slate-600">Novel yang pernah kamu baca tersimpan beserta posisi terakhirnya.</p>
    </div>

    <div class="mt-8 grid gap-4">
        @forelse($readingHistories as $history)
            @if($history->novel)
                <article class="flex flex-col gap-5 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                    @if($history->novel->cover)
                        <img src="{{ $history->novel->cover }}" alt="{{ $history->novel->title }}" class="h-32 w-full rounded-xl object-cover sm:h-24 sm:w-20">
                    @else
                        <div class="grid h-32 w-full place-items-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-700 p-3 text-center text-xs font-bold text-white sm:h-24 sm:w-20">
                            {{ $history->novel->title }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <span class="text-xs font-bold text-indigo-600">{{ $history->novel->category->name }}</span>
                        <h2 class="mt-1 text-xl font-black text-slate-950">{{ $history->novel->title }}</h2>
                        <p class="mt-1 text-sm text-slate-500">Terakhir dibaca {{ $history->updated_at->diffForHumans() }}</p>
                    </div>
                    <a href="{{ route('novels.show', $history->novel) }}" class="secondary-button text-center">Lanjutkan Membaca</a>
                </article>
            @endif
        @empty
            <div class="rounded-2xl border border-dashed border-stone-300 bg-white p-12 text-center">
                <h2 class="text-lg font-bold text-slate-900">Belum ada riwayat membaca</h2>
                <p class="mt-2 text-sm text-slate-500">Mulai buka novel dan posisi baca akan tersimpan otomatis.</p>
                <a href="{{ route('novels.index') }}" class="primary-button mt-5 inline-flex">Lihat Novel</a>
            </div>
        @endforelse
    </div>
</section>
@endsection
