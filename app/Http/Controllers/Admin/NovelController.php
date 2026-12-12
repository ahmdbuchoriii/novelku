<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Novel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NovelController extends Controller
{
    public function index(): View
    {
        $novels = Novel::with('category')->latest()->get();

        return view('admin.novels.index', compact('novels'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $novel = new Novel();

        return view('admin.novels.create', compact('categories', 'novel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'synopsis' => ['required', 'string'],
            'content' => ['required', 'string'],
            'cover' => ['nullable', 'url'],
        ]);

        Novel::create($validated);

        return redirect()->route('admin.novels.index')
            ->with('success', 'Novel berhasil ditambahkan.');
    }

    public function edit(Novel $novel): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.novels.edit', compact('categories', 'novel'));
    }

    public function update(Request $request, Novel $novel): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'synopsis' => ['required', 'string'],
            'content' => ['required', 'string'],
            'cover' => ['nullable', 'url'],
        ]);

        $novel->update($validated);

        return redirect()->route('admin.novels.index')
            ->with('success', 'Novel berhasil diperbarui.');
    }

    public function destroy(Novel $novel): RedirectResponse
    {
        $novel->delete();

        return redirect()->route('admin.novels.index')
            ->with('success', 'Novel berhasil dihapus.');
    }
}
