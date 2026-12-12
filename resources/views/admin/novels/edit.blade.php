@extends('layouts.app')

@section('title', 'Edit Novel - NovelKu')

@section('content')
<section class="mx-auto max-w-3xl px-5 py-12 lg:px-8">
    <div>
        <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Ruang pengelola</p>
        <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950">Edit Novel</h1>
        <p class="mt-3 text-slate-600">Perbarui informasi atau isi cerita {{ $novel->title }}.</p>
    </div>

    <div class="mt-8 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
        @include('admin.novels._form', [
            'action' => route('admin.novels.update', $novel),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
</section>
@endsection
