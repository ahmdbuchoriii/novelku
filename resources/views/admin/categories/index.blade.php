@extends('layouts.app')

@section('title', 'Kategori - NovelKu')

@section('content')
<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Ruang pengelola</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950">Data Kategori</h1>
            <p class="mt-3 text-slate-600">Atur genre untuk membantu pembaca menemukan cerita.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="primary-button">+ Tambah Kategori</a>
    </div>

    @if(session('success'))
        <div role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="mt-8 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">No</th>
                        <th scope="col" class="px-6 py-4 font-bold">Nama Kategori</th>
                        <th scope="col" class="px-6 py-4 font-bold">Jumlah Novel</th>
                        <th scope="col" class="px-6 py-4 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $category->novels_count }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <p class="font-bold text-slate-800">Belum ada kategori.</p>
                                <p class="mt-1 text-sm text-slate-500">Tambahkan kategori untuk mulai mengelompokkan novel.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="secondary-button mt-6">Kembali ke Dashboard</a>
</section>
@endsection
