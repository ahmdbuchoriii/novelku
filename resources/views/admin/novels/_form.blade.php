@if($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
@endif

<form action="{{ $action }}" method="POST" class="grid gap-6">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <div>
        <label for="title" class="mb-2 block text-sm font-bold text-slate-800">Judul Novel</label>
        <input id="title" type="text" name="title" class="field-input" value="{{ old('title', $novel->title) }}" required>
    </div>

    <div>
        <label for="author" class="mb-2 block text-sm font-bold text-slate-800">Penulis</label>
        <input id="author" type="text" name="author" class="field-input" value="{{ old('author', $novel->author) }}" required>
    </div>

    <div>
        <label for="category_id" class="mb-2 block text-sm font-bold text-slate-800">Kategori</label>
        <select id="category_id" name="category_id" class="field-input" required>
            <option value="">Pilih Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $novel->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="cover" class="mb-2 block text-sm font-bold text-slate-800">URL Cover Novel <span class="font-normal text-slate-500">(Opsional)</span></label>
        <input id="cover" type="url" name="cover" class="field-input" value="{{ old('cover', $novel->cover) }}">
    </div>

    <div>
        <label for="synopsis" class="mb-2 block text-sm font-bold text-slate-800">Sinopsis</label>
        <textarea id="synopsis" name="synopsis" class="field-input min-h-28" rows="3" required>{{ old('synopsis', $novel->synopsis) }}</textarea>
    </div>

    <div>
        <label for="content" class="mb-2 block text-sm font-bold text-slate-800">Isi Novel</label>
        <p class="mb-2 text-sm text-slate-500">Isi cerita akan dibaca pengguna. Gunakan Bahasa Indonesia.</p>
        <textarea id="content" name="content" class="field-input min-h-56" rows="8" required>{{ old('content', $novel->content) }}</textarea>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="primary-button">{{ $submitLabel }}</button>
        <a href="{{ route('admin.novels.index') }}" class="secondary-button">Kembali</a>
    </div>
</form>
