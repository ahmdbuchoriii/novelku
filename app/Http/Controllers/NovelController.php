<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Novel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NovelController extends Controller
{
    public function index(Request $request): View
    {
        $novels = Novel::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = (string) $request->string('search');
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery->where('title', 'like', '%'.$search.'%')
                        ->orWhere('author', 'like', '%'.$search.'%');
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category'));
            })
            ->latest()
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('novels.index', compact('novels', 'categories'));
    }

    public function show(Novel $novel): View
    {
        $novel->load('category');
        $readingHistory = auth()->user()
            ->readingHistories()
            ->where('novel_id', $novel->id)
            ->first();

        auth()->user()->readingHistories()->updateOrCreate(
            ['novel_id' => $novel->id],
            ['scroll_position' => $readingHistory?->scroll_position ?? 0],
        );

        $relatedNovels = Novel::with('category')
            ->where('category_id', $novel->category_id)
            ->whereKeyNot($novel->getKey())
            ->latest()
            ->take(3)
            ->get();

        $readingHistory = auth()->user()
            ->readingHistories()
            ->where('novel_id', $novel->id)
            ->first();

        return view('novels.show', compact('novel', 'relatedNovels', 'readingHistory'));
    }

    public function updateReadingProgress(Request $request, Novel $novel): JsonResponse
    {
        $validated = $request->validate([
            'scroll_position' => ['required', 'integer', 'min:0'],
        ]);

        auth()->user()->readingHistories()->updateOrCreate(
            ['novel_id' => $novel->id],
            ['scroll_position' => $validated['scroll_position']],
        );

        return response()->json(['saved' => true]);
    }

    public function readingHistory(): View
    {
        $readingHistories = auth()->user()
            ->readingHistories()
            ->with('novel.category')
            ->get();

        return view('novels.history', compact('readingHistories'));
    }
}
