<?php

use App\Auth\AccountAccess;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\TrainingPackageController;
use App\Auth\EffectiveRole;
use App\Http\Controllers\RoleSwitchController;
use App\Http\Controllers\BusinessAdministrationController;
use App\Http\Controllers\UserAdministrationController;
use App\Http\Controllers\PasswordChangeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DeveloperDashboardController;
use App\Http\Middleware\EnsureAccountAccess;
use Illuminate\Support\Facades\Route;

Route::get('/organization/logo', [OrganizationController::class, 'logo'])->name('organization.logo');
Route::get('/', fn () => redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:30,1')->name('login.store');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
Route::middleware(['auth', EnsureAccountAccess::class])->group(function () {
    Route::view('/password/change', 'auth.password-change')->name('password.change');
    Route::put('/password/change', [PasswordChangeController::class, 'update'])->middleware('throttle:10,1')->name('password.change.update');
    foreach (['developer'=>'developer', 'business'=>'app'] as $scope => $prefix) {
        Route::prefix($prefix)->name($scope.'.')->middleware(['can:workspace.'.$scope.'.access','can:users.manage'])->group(function () {
            Route::resource('users', UserAdministrationController::class)->only(['index','create','store','edit','update']);
        });
    }
    Route::get('/home', fn () => redirect()->route(AccountAccess::destination(EffectiveRole::role(auth()->user()))))->name('home');
    Route::post('/developer/testing-role', [RoleSwitchController::class, 'start'])->middleware('can:support.preview')->name('developer.testing.start');
    Route::post('/developer/testing-role/exit', [RoleSwitchController::class, 'stop'])->name('developer.testing.stop');
    Route::get('/developer', DeveloperDashboardController::class)->middleware('can:workspace.developer.access')->name('developer.home');
    Route::middleware(['can:workspace.developer.access', 'can:branding.manage'])->group(function () {
        Route::get('/developer/organization', [OrganizationController::class, 'edit'])->name('developer.organization');
        Route::put('/developer/organization', [OrganizationController::class, 'update'])->name('developer.organization.update');
    });
    Route::prefix('app')->name('business.')->middleware('can:workspace.business.access')->group(function () {
        Route::resource('packages', TrainingPackageController::class)->only(['index','create','store','edit','update'])->middleware('can:packages.view');
        Route::resource('branches', BranchController::class)->only(['index','create','store','edit','update'])->middleware('can:settings.business.manage');
        Route::post('/working-branch', [BranchController::class, 'select'])->name('branch.select');
        Route::get('/administration', [BusinessAdministrationController::class, 'index'])->middleware('can:users.manage')->name('administration');
        Route::get('/roles', [BusinessAdministrationController::class, 'roles'])->middleware('can:roles.business.assign')->name('roles');
        Route::get('/audit', [BusinessAdministrationController::class, 'audit'])->middleware('can:audit.local.view')->name('audit');
    });
    Route::view('/app', 'business.dashboard')->middleware(['can:workspace.business.access', 'can:dashboard.view'])->name('business.home');
});

if (app()->environment('local')) {
    Route::view('/prototype/login', 'prototypes.login')->name('prototype.login');
    Route::view('/prototype/dashboard', 'prototypes.dashboard')->name('prototype.dashboard');
}
