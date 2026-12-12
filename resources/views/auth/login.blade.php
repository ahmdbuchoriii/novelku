
@extends('layouts.app')

@section('title', 'Login - NovelKu')

@section('content')

<div class="mx-auto max-w-md px-5 py-16">
    <div class="rounded-3xl border border-stone-200 bg-white p-7 shadow-xl shadow-stone-200/50 md:p-9">
                    <h1 class="text-center text-3xl font-black text-slate-950">Masuk ke NovelKu</h1>
                    <p class="mt-2 text-center text-sm text-slate-500">Lanjutkan perjalanan membaca kamu.</p>

                    @if(session('error'))
                        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="mt-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST" class="mt-7 grid gap-5">
                        @csrf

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

                        <button class="primary-button w-full">
                            Masuk
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-slate-500">
                        Belum punya akun?
                        <a href="{{ url('/register') }}" class="font-bold text-indigo-600">Daftar</a>
                    </p>

                </div>
</div>

@endsection
