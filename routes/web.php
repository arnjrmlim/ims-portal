<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TicketController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard (requires authentication)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index')->middleware('auth');

// Public ticket submission (no login required)
Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tickets/submitted/{ticket}', [TicketController::class, 'submitted'])->name('tickets.submitted');
Route::get('/get-computer-name', [TicketController::class, 'getComputerName'])->name('tickets.computer-name');
Route::get('/my-tickets', [TicketController::class, 'myTickets'])->name('tickets.my');

// Ticket Management (requires authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
    Route::get('/tickets/{ticket}/timeline', [TicketController::class, 'timeline'])->name('tickets.timeline');
    Route::get('/tickets/{ticket}/download/{attachment}', [TicketController::class, 'download'])->name('tickets.download');
    Route::get('/tickets/{ticket}/preview/{attachment}', [TicketController::class, 'preview'])->name('tickets.preview');
});

// Desktop notification polling (requires authentication, Admin/Technician only)
Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/poll',           [NotificationController::class, 'poll'])->name('poll');
    Route::get('/preference',     [NotificationController::class, 'getPreference'])->name('preference.get');
    Route::post('/preference',    [NotificationController::class, 'setPreference'])->name('preference.set');
    Route::post('/test',          [NotificationController::class, 'test'])->name('test');
});
