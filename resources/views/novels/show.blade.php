@extends('layouts.app')

@section('title', $novel->title . ' - NovelKu')

@section('content')
<section class="bg-slate-950 text-white">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 py-12 md:grid-cols-[220px_1fr] lg:px-8 lg:py-16">
        @if($novel->cover)
            <img src="{{ $novel->cover }}" alt="Cover {{ $novel->title }}" class="h-[330px] w-full rounded-2xl object-cover shadow-2xl md:h-[300px]">
        @else
            <div class="grid h-[330px] w-full place-items-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-700 p-8 text-center shadow-2xl md:h-[300px]">
                <span class="text-3xl font-black leading-tight">{{ $novel->title }}</span>
            </div>
        @endif
        <div class="flex flex-col justify-end">
            <a href="{{ route('novels.index') }}" class="mb-6 w-fit text-sm font-bold text-indigo-300 hover:text-white">&larr; Kembali ke daftar novel</a>
            <span class="w-fit rounded-full bg-indigo-500/20 px-3 py-1 text-xs font-bold text-indigo-200">{{ $novel->category->name }}</span>
            <h1 class="mt-4 text-4xl font-black leading-tight md:text-5xl">{{ $novel->title }}</h1>
            <p class="mt-3 text-lg text-slate-300">oleh <strong class="text-white">{{ $novel->author }}</strong></p>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_280px]">
        <article>
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm md:p-8">
                <h2 class="text-2xl font-black text-slate-950">Sinopsis</h2>
                <p class="mt-4 leading-8 text-slate-600">{{ $novel->synopsis }}</p>
            </div>
            <div class="mt-8 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm md:p-10">
                <h2 class="text-2xl font-black text-slate-950">Isi Novel</h2>
                <div class="mt-6 text-[17px] leading-9 text-slate-700">{!! nl2br(e($novel->content)) !!}</div>
            </div>
        </article>

        @if($relatedNovels->isNotEmpty())
            <aside>
                <h2 class="text-lg font-black text-slate-950">Novel serupa</h2>
                <div class="mt-4 grid gap-4">
                    @foreach($relatedNovels as $relatedNovel)
                        <a href="{{ route('novels.show', $relatedNovel) }}" class="group flex gap-3 rounded-xl border border-stone-200 bg-white p-3 transition hover:border-indigo-200 hover:shadow-md">
                            @if($relatedNovel->cover)
                                <img src="{{ $relatedNovel->cover }}" alt="{{ $relatedNovel->title }}" class="h-20 w-16 rounded-lg object-cover">
                            @else
                                <div class="grid h-20 w-16 shrink-0 place-items-center rounded-lg bg-indigo-600 p-2 text-center text-[10px] font-bold text-white">{{ $relatedNovel->title }}</div>
                            @endif
                            <div class="py-1">
                                <h3 class="line-clamp-2 text-sm font-bold text-slate-900 group-hover:text-indigo-700">{{ $relatedNovel->title }}</h3>
                                <p class="mt-2 text-xs text-slate-500">{{ $relatedNovel->author }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>
        @endif
    </div>
</section>

<script>
    (() => {
        const initialPosition = {{ $readingHistory?->scroll_position ?? 0 }};
        const progressUrl = @json(route('novels.progress', $novel));
        const csrfToken = @json(csrf_token());
        let saveTimer;

        if (initialPosition > 0) {
            window.requestAnimationFrame(() => {
                window.scrollTo({ top: initialPosition, behavior: 'smooth' });
            });
        }

        const saveProgress = () => {
            window.clearTimeout(saveTimer);
            saveTimer = window.setTimeout(() => {
                fetch(progressUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ scroll_position: window.scrollY }),
                    keepalive: true,
                }).catch(() => {});
            }, 400);
        };

        window.addEventListener('scroll', saveProgress, { passive: true });
        window.addEventListener('pagehide', () => {
            const body = new URLSearchParams({
                scroll_position: String(window.scrollY),
                _token: csrfToken,
            });

            fetch(progressUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body,
                keepalive: true,
            }).catch(() => {});
        });
    })();
</script>
@endsection
