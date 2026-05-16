<?php

namespace App\Providers;

use App\Models\Invoice;
use App\Policies\InvoicePolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Service container tự resolve qua constructor injection
        // Không cần bind thủ công vì dùng concrete classes
    }

    public function boot(): void
    {
        // Đăng ký Policy
        Gate::policy(Invoice::class, InvoicePolicy::class);
    }
}