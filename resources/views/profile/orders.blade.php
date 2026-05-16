@extends('layouts.app')

@section('title', 'Lịch sử đặt vé — Lycoria')

@push('styles')
<style>
    .orders-bg {
        position: fixed; inset: 0; z-index: -1;
        background:
            radial-gradient(ellipse 60% 40% at 20% 0%,
                rgba(232,184,75,.05) 0%, transparent 55%),
            #080810;
    }
    .mica {
        background: rgba(18,18,28,.75);
        backdrop-filter: blur(36px) saturate(160%);
        -webkit-backdrop-filter: blur(36px) saturate(160%);
    }
</style>
@endpush

@section('content')

<div class="orders-bg" aria-hidden="true"></div>

<div class="min-h-screen pt-10 pb-20 px-4 sm:px-8 lg:px-16">
<div class="max-w-3xl mx-auto">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-white/35 mb-8">
        <a href="{{ route('home') }}"
           class="hover:text-white/60 transition-colors duration-200">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('profile.show') }}"
           class="hover:text-white/60 transition-colors duration-200">Tài khoản</a>
        <span>/</span>
        <span class="text-white/55">Lịch sử đặt vé</span>
    </nav>

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-['Playfair_Display'] text-2xl lg:text-3xl font-black
                       text-white leading-tight mb-1">
                Lịch sử đặt vé
            </h1>
            <p class="text-sm text-white/40">
                Tài khoản: <span class="text-white/60">{{ Auth::user()->name }}</span>
            </p>
        </div>
        <a href="{{ route('profile.show') }}"
           class="flex items-center gap-2 px-4 py-2.5 rounded-2xl text-sm font-semibold
                  text-white/50 border border-white/10 bg-white/4
                  hover:text-white/75 hover:border-white/20 transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 12H5M12 5l-7 7 7 7"/>
            </svg>
            Tài khoản
        </a>
    </div>

    {{-- Danh sách đơn --}}
    @if($invoices->isEmpty())
        <div class="mica rounded-3xl border border-white/8 p-16 text-center">
            <div style="font-size:48px;margin-bottom:16px;">🎟️</div>
            <h3 class="font-['Playfair_Display'] text-xl font-black text-white/50 mb-2">
                Chưa có đơn đặt vé nào
            </h3>
            <p class="text-sm text-white/30 mb-6">
                Hãy đặt vé để tận hưởng những bộ phim tuyệt vời!
            </p>
            <a href="{{ route('movies.now-showing') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl text-sm font-bold
                      text-[#080810] transition-all duration-200 hover:opacity-90"
               style="background:var(--accent,#e8b84b)">
                🎬 Xem phim đang chiếu
            </a>
        </div>

    @else
        {{-- Kết quả + filter đơn giản --}}
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm text-white/35">
                <span class="font-semibold text-white/60">{{ $invoices->total() }}</span>
                đơn đặt vé
            </p>
        </div>

        <div class="space-y-4">
            @foreach($invoices as $invoice)
                <x-invoice-card :invoice="$invoice" :compact="false" />
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($invoices->hasPages())
            <div class="mt-8 flex justify-center">
                @include('movies._partials.pagination', ['paginator' => $invoices])
            </div>
        @endif
    @endif

</div>
</div>

@endsection