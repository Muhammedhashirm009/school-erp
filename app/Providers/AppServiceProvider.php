<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (DB::connection() instanceof \Illuminate\Database\SQLiteConnection) {
            DB::statement('PRAGMA journal_mode=WAL;');
        }

        // Restrict deleting records to Admin only
        \Illuminate\Support\Facades\Gate::define('delete-record', function (\App\Models\User $user) {
            return $user->role === 'admin';
        });

        // Restrict creating/editing fee structures to Admin only
        \Illuminate\Support\Facades\Gate::define('manage-fee-structures', function (\App\Models\User $user) {
            return $user->role === 'admin';
        });

        // Restrict modifying/paying finalized/paid payroll runs to Admin only
        \Illuminate\Support\Facades\Gate::define('modify-payroll', function (\App\Models\User $user, ?\App\Models\PayrollRun $payrollRun = null) {
            if ($payrollRun && in_array($payrollRun->status, ['finalized', 'paid'])) {
                return $user->role === 'admin';
            }
            return true;
        });
    }
}
