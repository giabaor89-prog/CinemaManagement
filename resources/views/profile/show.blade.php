@extends('layouts.app')

@section('title', 'Tài khoản của tôi — Lycoria')

@push('styles')
<style>
    .profile-bg {
        position: fixed; inset: 0; z-index: -1;
        background:
            radial-gradient(ellipse 60% 40% at 80% 0%,
                rgba(232,184,75,.06) 0%, transparent 55%),
            #080810;
    }
    .mica {
        background: rgba(18,18,28,.75);
        backdrop-filter: blur(36px) saturate(160%);
        -webkit-backdrop-filter: blur(36px) saturate(160%);
    }
    .stat-card {
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 16px;
        padding: 20px;
        text-align: center;
    }
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')

<div class="profile-bg" aria-hidden="true"></div>

<div class="min-h-screen pt-10 pb-20 px-4 sm:px-8 lg:px-16">
<div class="max-w-4xl mx-auto">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-white/35 mb-8">
        <a href="{{ route('home') }}"
           class="hover:text-white/60 transition-colors duration-200">Trang chủ</a>
        <span>/</span>
        <span class="text-white/55">Tài khoản của tôi</span>
    </nav>

    {{-- ── Hero Profile Card ── --}}
    <div class="mica rounded-3xl border border-white/8 p-8 mb-6">
        <div class="flex items-start gap-6 flex-wrap">

            {{-- Avatar --}}
            <div class="relative flex-shrink-0">
                <div class="w-20 h-20 rounded-2xl flex items-center justify-center
                            text-3xl font-black text-[#080810]"
                     style="background:linear-gradient(135deg,var(--accent,#e8b84b),rgba(232,184,75,.6))">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                @if($user->membership)
                    <div class="absolute -bottom-2 -right-2 px-2 py-0.5 rounded-lg
                                text-[9px] font-black tracking-wider"
                         style="background:var(--accent,#e8b84b);color:#080810">
                        {{ strtoupper($user->membership->name) }}
                    </div>
                @endif
            </div>

            {{-- Thông tin + inline edit name --}}
            <div class="flex-1 min-w-0">

                {{-- Tên — inline editable --}}
                <div class="mb-1">
                    <x-profile-update-name />
                </div>

                {{-- Email + metadata --}}
                <p class="text-sm text-white/40 mb-3">{{ $user->email }}</p>

                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-xs font-bold px-3 py-1.5 rounded-xl
                                 bg-white/5 border border-white/10 text-white/50
                                 uppercase tracking-wide">
                        {{ $user->role?->name ?? 'Customer' }}
                    </span>
                    <span class="text-xs text-white/30">
                        Tham gia {{ $user->created_at->format('d/m/Y') }}
                    </span>

                    {{-- Link lịch sử đặt vé — inline, nhỏ gọn --}}
                    <a href="{{ route('profile.orders') }}"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold
                              transition-colors duration-150 hover:opacity-75"
                       style="color:var(--accent,#e8b84b)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                        </svg>
                        Lịch sử đặt vé
                    </a>
                </div>
            </div>

        </div>
    </div>

    {{-- ── Thống kê ── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        @foreach([
            ['icon' => '🎟️', 'value' => $stats['total_orders'],  'label' => 'Tổng đơn'],
            ['icon' => '✅', 'value' => $stats['paid_orders'],   'label' => 'Đã thanh toán'],
            ['icon' => '🪑', 'value' => $stats['total_tickets'], 'label' => 'Vé đã mua'],
            ['icon' => '💰',
             'value' => number_format($stats['total_spent'], 0, ',', '.') . 'đ',
             'label' => 'Tổng chi tiêu'],
        ] as $stat)
            <div class="stat-card">
                <div style="font-size:24px;margin-bottom:8px;">{{ $stat['icon'] }}</div>
                <div class="text-lg font-black text-white mb-0.5"
                     @style(['color:var(--accent,#e8b84b)' => str_contains($stat['value'], 'đ')])>
                    {{ $stat['value'] }}
                </div>
                <div class="text-xs text-white/35">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- ── Thông tin cá nhân + Hạng thành viên ── --}}
    <div class="grid md:grid-cols-2 gap-6 mb-6">

        {{-- Thông tin cá nhân --}}
        <div class="mica rounded-3xl border border-white/8 p-6">
            <h2 class="font-semibold text-base text-white/85 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Thông tin cá nhân
            </h2>
            <div class="space-y-3">
                @foreach([
                    ['Hạng thành viên', $user->membership?->name ?? 'Bronze'],
                    ['Điểm tích lũy',   number_format($user->points, 0, ',', '.') . ' điểm'],
                    ['Vai trò',         $user->role?->name ?? 'customer'],
                ] as [$label, $value])
                    <div class="flex items-start gap-4 p-3.5 rounded-xl bg-white/3
                                border border-white/6">
                        <span class="text-xs text-white/35 w-32 flex-shrink-0 pt-0.5">
                            {{ $label }}
                        </span>
                        <span class="text-sm font-semibold text-white/80 min-w-0 break-words">
                            {{ $value }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Hạng thành viên --}}
        <div class="mica rounded-3xl border border-white/8 p-6">
            <h2 class="font-semibold text-base text-white/85 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25
                             L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Hạng thành viên
            </h2>

            @php
                $membershipConfig = [
                    'Bronze' => ['color' => '#cd7f32', 'bg' => 'rgba(205,127,50,.12)',
                                 'border'=> 'rgba(205,127,50,.3)', 'next' => 'Silver',
                                 'nextPoints' => 500, 'icon' => '🥉'],
                    'Silver' => ['color' => '#c0c0c0', 'bg' => 'rgba(192,192,192,.12)',
                                 'border'=> 'rgba(192,192,192,.3)', 'next' => 'Gold',
                                 'nextPoints' => 2000, 'icon' => '🥈'],
                    'Gold'   => ['color' => '#e8b84b', 'bg' => 'rgba(232,184,75,.12)',
                                 'border'=> 'rgba(232,184,75,.3)', 'next' => null,
                                 'nextPoints' => null, 'icon' => '🥇'],
                ];
                $tier     = $user->membership?->name ?? 'Bronze';
                $cfg      = $membershipConfig[$tier] ?? $membershipConfig['Bronze'];
                $points   = $user->points;
                $progress = $cfg['nextPoints']
                    ? min(100, round($points / $cfg['nextPoints'] * 100))
                    : 100;
            @endphp

            <div class="rounded-2xl p-5 mb-4 text-center"
                 style="background:{{ $cfg['bg'] }};border:1px solid {{ $cfg['border'] }}">
                <div style="font-size:36px;margin-bottom:8px;">{{ $cfg['icon'] }}</div>
                <div class="text-xl font-black mb-1"
                     style="color:{{ $cfg['color'] }}">{{ $tier }}</div>
                <div class="text-xs text-white/40">
                    {{ number_format($points, 0, ',', '.') }} điểm
                </div>
            </div>

            @if($cfg['next'])
                <div>
                    <div class="flex justify-between text-xs text-white/35 mb-2">
                        <span>Tiến đến hạng
                            <strong class="text-white/55">{{ $cfg['next'] }}</strong>
                        </span>
                        <span>{{ $progress }}%</span>
                    </div>
                    <div class="h-1.5 bg-white/8 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500"
                             style="width:{{ $progress }}%;background:{{ $cfg['color'] }}">
                        </div>
                    </div>
                    <p class="text-xs text-white/25 mt-2 text-center">
                        Cần thêm
                        {{ number_format(max(0, $cfg['nextPoints'] - $points), 0, ',', '.') }}
                        điểm để lên hạng {{ $cfg['next'] }}
                    </p>
                </div>
            @else
                <p class="text-xs text-center" style="color:{{ $cfg['color'] }}">
                    🎉 Bạn đang ở hạng cao nhất!
                </p>
            @endif
        </div>
    </div>

    {{-- ── Đổi mật khẩu (component) + Modal ── --}}
    <div class="mb-6"
         x-data="{
             showForgot: {{ session('open_reset_form') || session('forgot_step') ? 'true' : 'false' }},
             forgotEmail: '{{ Auth::user()->email }}',
         }">
        <x-profile-update-password />
        
        {{-- Modal Quên MK — moved to top level to avoid stacking context issues --}}
        <x-forgot-password-modal show-var="showForgot" email-var="forgotEmail" />
    </div>

    {{-- ── Đơn hàng gần nhất ── --}}
    @if($recentOrders->isNotEmpty())
        <div class="mica rounded-3xl border border-white/8 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold text-base text-white/85 flex items-center gap-2">
                    <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                        <rect x="9" y="3" width="6" height="4" rx="1"/>
                    </svg>
                    Đơn hàng gần nhất
                </h2>
                <a href="{{ route('profile.orders') }}"
                   class="text-xs font-semibold flex items-center gap-1
                          hover:opacity-75 transition-opacity"
                   style="color:var(--accent,#e8b84b)">
                    Xem tất cả
                    <svg width="12" height="12" fill="none" stroke="currentColor"
                         stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="space-y-3">
                @foreach($recentOrders as $invoice)
                    <x-invoice-card :invoice="$invoice" :compact="false" />
                @endforeach
            </div>
        </div>
    @endif

</div>
</div>

@endsection