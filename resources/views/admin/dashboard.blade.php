@extends('layouts.app')

@section('title', 'Dashboard Admin - NovelKu')

@section('content')
<section class="relative overflow-hidden border-b border-stone-200 bg-white">
    <div class="absolute inset-y-0 right-0 w-1/2 bg-gradient-to-bl from-indigo-100 via-violet-50 to-transparent opacity-80"></div>
    <div class="relative mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
        <span class="inline-flex rounded-full border border-indigo-100 bg-indigo-50 px-4 py-2 text-xs font-bold uppercase tracking-widest text-indigo-700">Ruang pengelola</span>
        <h1 class="mt-5 text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">Dashboard Admin</h1>
        <p class="mt-4 max-w-2xl text-lg leading-8 text-slate-600">Selamat datang kembali, {{ auth()->user()->name }}. Kelola cerita dan kategori NovelKu dari sini.</p>
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <article class="novel-card flex flex-col p-6">
            <span class="grid size-12 place-items-center rounded-2xl bg-indigo-50 text-indigo-600">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                </svg>
            </span>
            <h2 class="mt-5 text-xl font-black text-slate-950">Data Novel</h2>
            <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">Kelola daftar novel yang tersedia di website NovelKu.</p>
            <a href="{{ route('admin.novels.index') }}" class="primary-button mt-6 w-fit">Kelola Novel</a>
        </article>

        <article class="novel-card flex flex-col p-6">
            <span class="grid size-12 place-items-center rounded-2xl bg-violet-50 text-violet-600">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 5h16M4 12h16M4 19h16"/>
                    <circle cx="8" cy="5" r="2" fill="white"/><circle cx="16" cy="12" r="2" fill="white"/><circle cx="10" cy="19" r="2" fill="white"/>
                </svg>
            </span>
            <h2 class="mt-5 text-xl font-black text-slate-950">Kategori</h2>
            <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">Atur genre novel seperti romance, horor, dan fantasi.</p>
            <a href="{{ route('admin.categories.index') }}" class="primary-button mt-6 w-fit">Kelola Kategori</a>
        </article>

        <article class="novel-card flex flex-col p-6">
            <span class="grid size-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M5 21a7 7 0 0 1 14 0"/>
                </svg>
            </span>
            <h2 class="mt-5 text-xl font-black text-slate-950">Akun Admin</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">{{ auth()->user()->name }}</p>
            <span class="mt-4 w-fit rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Administrator</span>
            <form action="{{ route('logout') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit" class="secondary-button border-red-200 text-red-600 hover:border-red-300 hover:bg-red-50">Keluar</button>
            </form>
        </article>
    </div>
</section>
@endsection
