@extends('layouts.app')

@section('title', 'Tambah Kategori - NovelKu')

@section('content')
    <section class="mx-auto max-w-3xl px-5 py-12 lg:px-8">
        <div>
            <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Ruang pengelola</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950">Tambah Kategori</h1>
            <p class="mt-3 text-slate-600">Buat genre baru untuk koleksi novel NovelKu.</p>
        </div>

        <div class="mt-8 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            @if($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.categories.store') }}" method="POST" class="grid gap-6">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-bold text-slate-800">Nama Kategori</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="field-input" required>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="primary-button">Simpan Kategori</button>
                    <a href="{{ route('admin.categories.index') }}" class="secondary-button">Kembali</a>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
