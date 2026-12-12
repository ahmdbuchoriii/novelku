
@extends('layouts.app')

@section('title', 'Register - NovelKu')

@section('content')

<div class="mx-auto max-w-md px-5 py-16">
    <div class="rounded-3xl border border-stone-200 bg-white p-7 shadow-xl shadow-stone-200/50 md:p-9">
                    <h1 class="text-center text-3xl font-black text-slate-950">Daftar NovelKu</h1>
                    <p class="mt-2 text-center text-sm text-slate-500">Buat akun dan mulai menemukan cerita baru.</p>

                    @if($errors->any())
                        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ url('/register') }}" method="POST" class="mt-7 grid gap-5">
                        @csrf

                        <div class="grid gap-2">
                            <label class="text-sm font-bold text-slate-700">Nama</label>
                            <input type="text" name="name"
                                class="field-input" required>
                        </div>

                        <div class="grid gap-2">
                            <label class="text-sm font-bold text-slate-700">Email</label>
                            <input type="email" name="email"
                                class="field-input" required>
                        </div>

                        <div class="grid gap-2">
                            <label class="text-sm font-bold text-slate-700">Password</label>
                            <input type="password" name="password"
                                class="field-input" required>
                        </div>

                        <div class="grid gap-2">
                            <label class="text-sm font-bold text-slate-700">Konfirmasi Password</label>
                            <input type="password"
                                name="password_confirmation"
                                class="field-input" required>
                        </div>

                        <button class="primary-button w-full">
                            Register
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-slate-500">
                        Sudah punya akun?
                        <a href="{{ url('/login') }}" class="font-bold text-indigo-600">Masuk</a>
                    </p>

                </div>
</div>

@endsection
