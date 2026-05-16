@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('topbar-actions')
    {{-- Placeholder: owner/manager có thể có nút export --}}
    @if(Auth::user()->isOwner() || Auth::user()->isManager())
        <button class="topbar-btn">
            <svg width="12" height="12" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Xuất báo cáo
        </button>
    @endif
@endsection

@section('content')

@php
    $user      = Auth::user();
    $isOwner   = $user->isOwner();
    $isManager = $user->isManager();
    $isStaff   = $user->isStaff();
    $branch    = $user->branch;
@endphp

{{-- ── Greeting ── --}}
<div class="mb-6">
    <h1 style="font-size:20px;font-weight:600;color:var(--text-1);letter-spacing:-.01em;margin-bottom:4px;">
        Xin chào, {{ $user->name }}
    </h1>
    <p style="font-size:13px;color:var(--text-3);">
        @if($isOwner)
            Tổng quan toàn hệ thống Lycoria
        @elseif($isManager)
            {{ $branch?->name ?? 'Chi nhánh của bạn' }} — Quản lý & vận hành
        @else
            {{ $branch?->name ?? 'Chi nhánh của bạn' }} — Ca làm việc hôm nay
        @endif
    </p>
</div>

{{-- ── STAT CARDS ── --}}
{{-- Staff thấy: Hoá đơn hôm nay, Vé bán ra, Doanh thu ca --}}
{{-- Manager thêm: Nhân viên, Tổng DT rạp --}}
{{-- Owner thêm: Tất cả rạp --}}

<div class="{{ $isOwner ? 'grid-4' : ($isManager ? 'grid-4' : 'grid-3') }} mb-6">

    {{-- Tất cả đều thấy --}}
    <div class="stat-card">
        <div class="stat-label">Hoá đơn hôm nay</div>
        <div class="stat-value">{{ $invoicesTodayCount }}</div>
        <div class="stat-sub">
            <span>@if($invoicesTodayCount > 0){{ number_format($invoicesToday->sum('grand_total'), 0, ',', '.') }}đ @else Chưa có @endif</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Vé bán ra</div>
        <div class="stat-value">{{ $ticketsSoldCount }}</div>
        <div class="stat-sub">Trong ngày</div>
    </div>

    @if($isManager || $isOwner)
        <div class="stat-card">
            <div class="stat-label">
                {{ $isOwner ? 'Tổng DT hệ thống' : 'Doanh thu rạp' }}
            </div>
            <div class="stat-value">{{ $revenue > 0 ? number_format($revenue / 1000000, 1, ',', '.') . 'M' : '—' }}</div>
            <div class="stat-sub">Tháng này</div>
        </div>
    @endif

    @if($isOwner)
        <div class="stat-card">
            <div class="stat-label">Chi nhánh hoạt động</div>
            <div class="stat-value">{{ $activeBranches }}</div>
            <div class="stat-sub">Toàn hệ thống</div>
        </div>
    @endif

    @if($isManager || $isOwner)
        <div class="stat-card">
            <div class="stat-label">Nhân viên hôm nay</div>
            <div class="stat-value">{{ $staffTodayCount }}</div>
            <div class="stat-sub">Đang làm việc</div>
        </div>
    @endif

    @if(!$isOwner && !$isManager)
        <div class="stat-card">
            <div class="stat-label">Doanh thu ca</div>
            <div class="stat-value">{{ $shiftRevenue > 0 ? number_format($shiftRevenue / 1000000, 1, ',', '.') . 'M' : '—' }}</div>
            <div class="stat-sub">Ca hiện tại</div>
        </div>
    @endif

</div>

{{-- ── BẢNG DỮ LIỆU ── --}}
<div class="grid-2 mb-6">

    {{-- Hoá đơn gần nhất --}}
    <div class="data-table-wrap">
        <div class="data-table-header">
            <span class="data-table-title">Hoá đơn gần nhất</span>
            <span class="data-table-count">{{ $recentInvoices->count() }}</span>
            <a href="{{ route('admin.invoices.index') }}"
               style="margin-left:auto;font-size:12px;color:var(--text-3);text-decoration:none;
                      transition:color .15s;"
               onmouseover="this.style.color='var(--text-1)'"
               onmouseout="this.style.color='var(--text-3)'">
               Xem tất cả →
            </a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã HĐ</th>
                    <th>Khách</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentInvoices as $inv)
                <tr>
                    <td><a href="{{ route('admin.invoices.show', $inv->id) }}" style="color:var(--primary);text-decoration:none;cursor:pointer;">#{{ str_pad($inv->id, 6, '0', STR_PAD_LEFT) }}</a></td>
                    <td>{{ $inv->customer?->name ?? '—' }}</td>
                    <td>{{ number_format($inv->grand_total, 0, ',', '.') }}đ</td>
                    <td><span class="badge badge-{{ match($inv->transaction?->status) { 'success'=>'success','refunded'=>'info','failed'=>'error',default=>'warning' } }}">{{ $inv->transaction?->status ?? 'pending' }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:32px;color:var(--text-3);
                                           font-size:12px;font-family:'DM Mono',monospace;">
                        Chưa có hoá đơn
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Suất chiếu hôm nay (chỉ manager+) hoặc Ca làm việc (staff) --}}
    @if($isManager || $isOwner)
        <div class="data-table-wrap">
            <div class="data-table-header">
                <span class="data-table-title">Suất chiếu hôm nay</span>
                <span class="data-table-count">{{ $showtoday?->count() ?? 0 }}</span>
                <a href="{{ route('admin.showtimes.index') }}"
                   style="margin-left:auto;font-size:12px;color:var(--text-3);text-decoration:none;
                          transition:color .15s;"
                   onmouseover="this.style.color='var(--text-1)'"
                   onmouseout="this.style.color='var(--text-3)'">
                   Xem tất cả →
                </a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Phim</th>
                        <th>Giờ chiếu</th>
                        <th>Phòng</th>
                        <th>Còn ghế</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($showtoday ?? [] as $show)
                    <tr>
                        <td>{{ $show->movie?->title ?? '—' }}</td>
                        <td>{{ $show->start_time->format('H:i') }}</td>
                        <td>{{ $show->room?->name ?? '—' }}</td>
                        <td>{{ $show->available_seats ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;padding:32px;color:var(--text-3);
                                               font-size:12px;font-family:'DM Mono',monospace;">
                            Chưa có suất chiếu
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        {{-- Staff: thông tin ca làm việc --}}
        <div class="data-table-wrap">
            <div class="data-table-header">
                <span class="data-table-title">Ca làm việc của tôi</span>
            </div>
            @php
                $workToday = App\Models\WorkSchedule::where('staff_id', $user->id)
                    ->whereDate('work_date', \Carbon\Carbon::today())
                    ->first();
            @endphp
            <div style="padding:32px;text-align:center;">
                @if($workToday)
                    <div style="color:var(--text-1);font-weight:600;margin-bottom:8px;">
                        Hôm nay {{ $workToday->work_date->format('d/m/Y') }}
                    </div>
                    <div style="color:var(--text-2);font-size:13px;margin-bottom:4px;">
                        <strong>{{ $workToday->start_time }}</strong> - <strong>{{ $workToday->end_time }}</strong>
                    </div>
                    <div style="color:var(--text-3);font-size:12px;">
                        {{ $workToday->shift_type ?? '—' }}
                    </div>
                @else
                    <div style="color:var(--text-3);font-size:12px;font-family:'DM Mono',monospace;">
                        Chưa có ca làm việc
                    </div>
                @endif
            </div>
        </div>
    @endif

</div>

{{-- ── OWNER ONLY: Tổng quan chi nhánh ── --}}
@if($isOwner)
    <div class="section-header">
        <div>
            <div class="section-title">Tổng quan chi nhánh</div>
            <div class="section-sub">Hiệu suất tháng này theo từng rạp</div>
        </div>
        <a href="{{ route('admin.branches.index') }}" class="topbar-btn">
            Quản lý chi nhánh →
        </a>
    </div>
    <div class="data-table-wrap mb-6">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Chi nhánh</th>
                    <th>Hoá đơn tháng</th>
                    <th>Doanh thu tháng</th>
                    <th>Tổng tích luỹ</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $branches = App\Models\CinemaBranch::with('invoices')->get();
                    $startMonth = \Carbon\Carbon::now()->startOfMonth();
                    $endMonth = \Carbon\Carbon::now()->endOfMonth();
                @endphp
                @forelse($branches as $branch)
                    @php
                        $monthInvoices = $branch->invoices()
                            ->whereBetween('created_at', [$startMonth, $endMonth])
                            ->get();
                        $monthRevenue = $monthInvoices
                            ->filter(fn($inv) => $inv->transaction?->status === 'success')
                            ->sum('grand_total');
                        $totalRevenue = $branch->invoices()
                            ->whereHas('transaction', fn($q) => $q->where('status', 'success'))
                            ->sum('grand_total');
                    @endphp
                    <tr>
                        <td>{{ $branch->name }}</td>
                        <td>{{ $monthInvoices->count() }}</td>
                        <td>{{ number_format($monthRevenue, 0, ',', '.') }}đ</td>
                        <td>{{ number_format($totalRevenue, 0, ',', '.') }}đ</td>
                        <td><span class="badge badge-{{ $monthInvoices->count() > 0 ? 'success' : 'warning' }}">{{ $monthInvoices->count() > 0 ? 'Hoạt động' : 'Im lặng' }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:40px;color:var(--text-3);
                                               font-size:12px;font-family:'DM Mono',monospace;">
                            Chưa có chi nhánh
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif

@endsection