<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: EnsureIsAdmin
 *
 * Bảo vệ toàn bộ route group /admin/*
 *
 * Luật:
 *   - Chưa đăng nhập     → redirect login
 *   - Role = customer    → abort 403 (không phải redirect về home,
 *                          tránh loop nếu home cũng auth)
 *   - Role = staff/manager/owner → cho qua
 *
 * Không phân biệt staff vs manager vs owner ở đây —
 * phân quyền chi tiết hơn nằm ở từng Controller/Policy.
 */
class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Chưa đăng nhập
        if (! $request->user()) {
            return redirect()->route('login')
                ->with('info', 'Vui lòng đăng nhập để tiếp tục.');
        }

        // Customer không có quyền vào admin
        if ($request->user()->role_id === Role::CUSTOMER) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}