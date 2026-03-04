<?php

use Illuminate\Support\Facades\Route;

// Auth controllers
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\LandingController;

// Admin controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\GuardController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\RosterController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendance;
use App\Http\Controllers\Admin\IncidentController as AdminIncident;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;

// Guard controllers
use App\Http\Controllers\Guard\DashboardController as GuardDashboard;
use App\Http\Controllers\Guard\AttendanceController as GuardAttendance;
use App\Http\Controllers\Guard\IncidentController as GuardIncident;

// Client controllers
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Client\SiteController as ClientSite;
use App\Http\Controllers\Client\AttendanceController as ClientAttendance;
use App\Http\Controllers\Client\IncidentController as ClientIncident;

/*
|--------------------------------------------------------------------------
| Public routes (no org context required)
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');

// Global register (creates org)
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Global login
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Password Reset
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendLink'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Organization-scoped routes  /{org_slug}/...
|--------------------------------------------------------------------------
*/

Route::prefix('{org_slug}')->middleware('organization')->group(function () {

    // Org-specific login
    Route::get('/login', [LoginController::class, 'showForm'])->name('org.login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('org.login.attempt');

    /*
    |----------------------------------------------------------------------
    | Admin & Org-Admin routes
    |----------------------------------------------------------------------
    */
    Route::middleware(['auth', 'role:org_admin,admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

        // Dashboard
        Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

        // Guards
        Route::resource('guards', GuardController::class);

        // Clients
        Route::resource('clients', ClientController::class);

        // Sites
        Route::resource('sites', SiteController::class);

        // Shifts
        Route::resource('shifts', ShiftController::class);

        // Roster
        Route::get('roster', [RosterController::class, 'index'])->name('roster.index');
        Route::get('roster/create', [RosterController::class, 'create'])->name('roster.create');
        Route::post('roster', [RosterController::class, 'store'])->name('roster.store');
        Route::delete('roster/{roster}', [RosterController::class, 'destroy'])->name('roster.destroy');
        Route::post('roster/copy-week', [RosterController::class, 'copyWeek'])->name('roster.copy-week');

        // Attendance (read-only)
        Route::get('attendance', [AdminAttendance::class, 'index'])->name('attendance.index');

        // Incidents
        Route::get('incidents', [AdminIncident::class, 'index'])->name('incidents.index');
        Route::get('incidents/{incident}', [AdminIncident::class, 'show'])->name('incidents.show');
        Route::post('incidents/{incident}/comment', [AdminIncident::class, 'addComment'])->name('incidents.comment');
        Route::patch('incidents/{incident}/resolve', [AdminIncident::class, 'resolve'])->name('incidents.resolve');

        // Reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/daily-attendance', [ReportController::class, 'dailyAttendance'])->name('reports.daily-attendance');
        Route::get('reports/monthly-summary', [ReportController::class, 'monthlySummary'])->name('reports.monthly-summary');
        Route::get('reports/incident-log', [ReportController::class, 'incidentLog'])->name('reports.incident-log');

        // Users
        Route::resource('users', UserController::class);
    });

    /*
    |----------------------------------------------------------------------
    | Guard routes
    |----------------------------------------------------------------------
    */
    Route::middleware(['auth', 'role:guard'])
        ->prefix('guard')
        ->name('guard.')
        ->group(function () {

        Route::get('/', [GuardDashboard::class, 'index'])->name('dashboard');

        // Attendance
        Route::get('attendance', [GuardAttendance::class, 'index'])->name('attendance.index');
        Route::post('attendance/check-in', [GuardAttendance::class, 'checkIn'])->name('attendance.check-in');
        Route::post('attendance/check-out', [GuardAttendance::class, 'checkOut'])->name('attendance.check-out');

        // Incidents
        Route::get('incidents/create', [GuardIncident::class, 'create'])->name('incidents.create');
        Route::post('incidents', [GuardIncident::class, 'store'])->name('incidents.store');
    });

    /*
    |----------------------------------------------------------------------
    | Client routes
    |----------------------------------------------------------------------
    */
    Route::middleware(['auth', 'role:client'])
        ->prefix('client')
        ->name('client.')
        ->group(function () {

        Route::get('/', [ClientDashboard::class, 'index'])->name('dashboard');

        // Sites (read-only)
        Route::get('sites', [ClientSite::class, 'index'])->name('sites.index');
        Route::get('sites/{id}', [ClientSite::class, 'show'])->name('sites.show');

        // Attendance (read-only)
        Route::get('attendance', [ClientAttendance::class, 'index'])->name('attendance.index');

        // Incidents (read-only)
        Route::get('incidents', [ClientIncident::class, 'index'])->name('incidents.index');
    });
});
