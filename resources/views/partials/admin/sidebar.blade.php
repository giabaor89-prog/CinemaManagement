{{--
    Partial: partials/admin/sidebar.blade.php
    Yêu cầu biến từ layout cha (đã khai báo trong @php của layouts/admin.blade.php):
        $user, $isOwner, $isManager, $isStaff, $roleName, $isActive (Closure)
--}}

<aside class="sidebar">

    {{-- Logo --}}
    <a href="{{ route('home') }}" class="sidebar-logo" title="Quay về trang chủ">
        <div class="sidebar-logo-mark">
            <svg width="14" height="14" fill="none" stroke="currentColor"
                 stroke-width="2.5" viewBox="0 0 24 24">
                <polygon points="23 7 16 12 23 17 23 7"/>
                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
            </svg>
        </div>
        <span class="sidebar-logo-text">Lycoria</span>
        <span class="sidebar-logo-badge">Admin</span>
    </a>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        {{-- ── TỔNG QUAN (tất cả roles) ── --}}
        <span class="nav-section-label">Tổng quan</span>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ $isActive('admin.dashboard') }}">
            <svg class="nav-item-icon" fill="none" stroke="currentColor"
                 stroke-width="1.8" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>
            Dashboard
        </a>

        {{-- ── VÉ & HOÁ ĐƠN (staff+) ── --}}
        <div class="nav-divider"></div>
        <span class="nav-section-label">Vé & Hoá đơn</span>

        <a href="{{ route('admin.invoices.index') }}"
           class="nav-item {{ $isActive('admin.invoices') }}">
            <svg class="nav-item-icon" fill="none" stroke="currentColor"
                 stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <polyline points="10 9 9 9 8 9"/>
            </svg>
            Hoá đơn
        </a>

        {{-- ── LỊCH CHIẾU (manager+) ── --}}
        @if($isOwner || $isManager)
            <a href="{{ route('admin.showtimes.index') }}"
               class="nav-item {{ $isActive('admin.showtimes') }}">
                <svg class="nav-item-icon" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8"  y1="2" x2="8"  y2="6"/>
                    <line x1="3"  y1="10" x2="21" y2="10"/>
                    <circle cx="12" cy="16" r="2" fill="currentColor" opacity=".6"/>
                </svg>
                Lịch chiếu
            </a>
        @endif

        {{-- ── NHÂN SỰ (manager+) ── --}}
        @if($isOwner || $isManager)
            <div class="nav-divider"></div>
            <span class="nav-section-label">Nhân sự</span>

            <a href="{{ route('admin.staff.index') }}"
               class="nav-item {{ $isActive('admin.staff') }}">
                <svg class="nav-item-icon" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                Nhân viên
            </a>
        @endif

        {{-- ── DOANH THU (manager+) ── --}}
        @if($isOwner || $isManager)
            <div class="nav-divider"></div>
            <span class="nav-section-label">Tài chính</span>

            <a href="{{ route('admin.revenue.index') }}"
               class="nav-item {{ $isActive('admin.revenue') }}">
                <svg class="nav-item-icon" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                </svg>
                Doanh thu
                @if($isOwner)
                    <span class="nav-badge">All</span>
                @endif
            </a>
        @endif

        {{-- ── OWNER ONLY: Phim + Chi nhánh + Manager ── --}}
        @if($isOwner)
            <div class="nav-divider"></div>
            <span class="nav-section-label">Hệ thống</span>

            <a href="{{ route('admin.movies.index') }}"
               class="nav-item {{ $isActive('admin.movies') }}">
                <svg class="nav-item-icon" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/>
                    <line x1="7"  y1="2"  x2="7"  y2="22"/>
                    <line x1="17" y1="2"  x2="17" y2="22"/>
                    <line x1="2"  y1="12" x2="22" y2="12"/>
                    <line x1="2"  y1="7"  x2="7"  y2="7"/>
                    <line x1="2"  y1="17" x2="7"  y2="17"/>
                    <line x1="17" y1="17" x2="22" y2="17"/>
                    <line x1="17" y1="7"  x2="22" y2="7"/>
                </svg>
                Quản lý phim
            </a>

            <a href="{{ route('admin.branches.index') }}"
               class="nav-item {{ $isActive('admin.branches') }}">
                <svg class="nav-item-icon" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Chi nhánh
            </a>

            <a href="{{ route('admin.staff.index') }}?role=manager"
               class="nav-item {{ request()->is('admin/staff*') && request('role') === 'manager' ? 'active' : '' }}">
                <svg class="nav-item-icon" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                Manager
            </a>
        @endif

    </nav>

    {{-- User info + logout --}}
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ $user->name }}</div>
                <div class="sidebar-user-role">{{ $roleName }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display:contents">
                @csrf
                <button type="submit" class="sidebar-logout" title="Đăng xuất">
                    <svg width="14" height="14" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

</aside>