<?php

use App\Auth\AccountAccess;
use App\Http\Controllers\SuperAdminController;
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
    foreach (['developer', 'super-admin'] as $scope) {
        Route::prefix($scope)->name($scope.'.')->middleware(['can:workspace.'.$scope.'.access','can:users.manage'])->group(function () {
            Route::resource('users', UserAdministrationController::class)->only(['index','create','store','edit','update']);
        });
    }
    Route::get('/home', fn () => redirect()->route(AccountAccess::destination(AccountAccess::role(auth()->user()))))->name('home');
    Route::get('/developer', DeveloperDashboardController::class)->middleware('can:workspace.developer.access')->name('developer.home');
    Route::middleware(['can:workspace.developer.access', 'can:branding.manage'])->group(function () {
        Route::get('/developer/organization', [OrganizationController::class, 'edit'])->name('developer.organization');
        Route::put('/developer/organization', [OrganizationController::class, 'update'])->name('developer.organization.update');
    });
    Route::prefix('super-admin')->name('super-admin.')->middleware('can:workspace.super-admin.access')->group(function () {
        Route::get('/', [SuperAdminController::class, 'index'])->middleware('can:users.manage')->name('home');
        Route::get('/roles', [SuperAdminController::class, 'roles'])->middleware('can:roles.business.assign')->name('roles');
        Route::get('/audit', [SuperAdminController::class, 'audit'])->middleware('can:audit.local.view')->name('audit');
    });
    Route::view('/app', 'auth.workspace', ['workspace' => 'Business'])->middleware('can:workspace.business.access')->name('business.home');
});

if (app()->environment('local')) {
    Route::view('/prototype/login', 'prototypes.login')->name('prototype.login');
    Route::view('/prototype/dashboard', 'prototypes.dashboard')->name('prototype.dashboard');
}
