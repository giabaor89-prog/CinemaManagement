@extends('layouts.app')

@section('title', $pageTitle . ' — Lycoria')

@push('styles')
<style>
    .pages-bg {
        position: fixed; inset: 0; z-index: -1;
        background:
            radial-gradient(ellipse 60% 40% at 30% 0%,
                rgba(232,184,75,.05) 0%, transparent 55%),
            radial-gradient(ellipse 50% 35% at 80% 100%,
                rgba(96,165,250,.03) 0%, transparent 50%),
            #080810;
    }
    .mica {
        background: rgba(18,18,28,.75);
        backdrop-filter: blur(36px) saturate(160%);
        -webkit-backdrop-filter: blur(36px) saturate(160%);
    }
    .prose-dark h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.25rem;
        font-weight: 800;
        color: rgba(240,240,242,.9);
        margin: 2rem 0 .75rem;
        padding-bottom: .5rem;
        border-bottom: 1px solid rgba(255,255,255,.08);
    }
    .prose-dark h3 {
        font-size: 1rem;
        font-weight: 700;
        color: rgba(240,240,242,.75);
        margin: 1.5rem 0 .5rem;
    }
    .prose-dark p {
        font-size: .9rem;
        line-height: 1.85;
        color: rgba(240,240,242,.5);
        margin-bottom: .85rem;
    }
    .prose-dark ul {
        list-style: none;
        padding: 0;
        margin-bottom: .85rem;
    }
    .prose-dark ul li {
        font-size: .9rem;
        line-height: 1.85;
        color: rgba(240,240,242,.5);
        padding-left: 1.25rem;
        position: relative;
        margin-bottom: .35rem;
    }
    .prose-dark ul li::before {
        content: '→';
        position: absolute;
        left: 0;
        color: rgba(232,184,75,.6);
        font-size: .8rem;
    }
    .prose-dark strong {
        color: rgba(240,240,242,.8);
        font-weight: 600;
    }
    .prose-dark a {
        color: #e8b84b;
        text-decoration: none;
        transition: opacity .15s;
    }
    .prose-dark a:hover { opacity: .75; }
</style>
@endpush

@section('content')

<div class="pages-bg" aria-hidden="true"></div>

<div class="min-h-screen pt-10 pb-20 px-4 sm:px-8 lg:px-16">
<div class="max-w-3xl mx-auto">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-white/35 mb-8">
        <a href="{{ route('home') }}"
           class="hover:text-white/60 transition-colors duration-200">
            Trang chủ
        </a>
        <span>/</span>
        <span class="text-white/55">{{ $pageTitle }}</span>
    </nav>

    {{-- Page hero --}}
    <div class="mb-8">
        <div class="text-4xl mb-4">{{ $pageIcon ?? '📄' }}</div>
        <h1 class="font-['Playfair_Display'] text-3xl lg:text-4xl font-black
                   text-white leading-tight mb-3">
            {{ $pageTitle }}
        </h1>
        @isset($pageSubtitle)
            <p class="text-base text-white/40 max-w-xl">{{ $pageSubtitle }}</p>
        @endisset
    </div>

    {{-- Content card --}}
    <div class="mica rounded-3xl border border-white/8 p-8 lg:p-10 prose-dark">
        {{ $slot }}
    </div>

    {{-- Back link --}}
    <div class="mt-6 text-center">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 text-sm text-white/30
                  hover:text-white/55 transition-colors duration-200">
            <svg width="14" height="14" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 12H5M12 5l-7 7 7 7"/>
            </svg>
            Quay về trang chủ
        </a>
    </div>

</div>
</div>

@endsection
