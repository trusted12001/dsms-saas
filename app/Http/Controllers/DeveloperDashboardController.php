<?php

namespace App\Http\Controllers;

use App\Models\User;
use Composer\InstalledVersions;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeveloperDashboardController extends Controller
{
    public function __invoke(): View
    {
        $themes = ['electric-fusion' => 'Electric Fusion', 'cyber-mint' => 'Cyber Mint', 'neon-aurora' => 'Neon Aurora', 'solar-pulse' => 'Solar Pulse'];
        $connected = false;
        $accounts = null;
        try {
            DB::connection()->getPdo();
            $connected = true;
            $accounts = User::query()->count();
        } catch (\Exception $exception) {
            // Do not expose connection details or exception messages in the dashboard.
        }

        return view('developer.dashboard', [
            'theme' => $themes[\App\Support\Organization::settings()->theme] ?? $themes['electric-fusion'],
            'connected' => $connected,
            'accounts' => $accounts,
            'driver' => (string) config('database.default'),
            'framework' => app()->version(),
            'phpVersion' => PHP_VERSION,
            'permissionVersion' => InstalledVersions::getPrettyVersion('spatie/laravel-permission'),
            'environment' => app()->environment(),
        ]);
    }
}
