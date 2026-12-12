@extends('layouts.app')

@section('title', 'Data Novel - NovelKu')

@section('content')
<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Ruang pengelola</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950">Data Novel</h1>
            <p class="mt-3 text-slate-600">Kelola cerita yang tersedia di perpustakaan NovelKu.</p>
        </div>
        <a href="{{ route('admin.novels.create') }}" class="primary-button">+ Tambah Novel</a>
    </div>

    @if(session('success'))
        <div role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="mt-8 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">No</th>
                        <th scope="col" class="px-6 py-4 font-bold">Judul Novel</th>
                        <th scope="col" class="px-6 py-4 font-bold">Penulis</th>
                        <th scope="col" class="px-6 py-4 font-bold">Kategori</th>
                        <th scope="col" class="px-6 py-4 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($novels as $novel)
                        <tr>
                            <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $novel->title }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $novel->author }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ $novel->category->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.novels.edit', $novel) }}" class="text-sm font-bold text-indigo-600 transition hover:text-indigo-800">Edit isi</a>
                                <form action="{{ route('admin.novels.destroy', $novel->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus novel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50">Hapus</button>
                                </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="font-bold text-slate-800">Belum ada data novel.</p>
                                <p class="mt-1 text-sm text-slate-500">Tambahkan novel untuk mengisi perpustakaan.</p>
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
