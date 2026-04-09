<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Admin routes
Route::get('/admin', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin', [AdminController::class, 'login'])->name('admin.login.submit');
Route::redirect('/admin/login', '/admin');
Route::get('/admin/register', [AdminController::class, 'showRegister'])->name('admin.register');
Route::post('/admin/register', [AdminController::class, 'register'])->name('admin.register.submit');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware('auth:admin');
Route::get('/admin/create-event', [AdminController::class, 'createEvent'])->name('admin.create-event')->middleware('auth:admin');
Route::get('/admin/events', [AdminController::class, 'eventHistory'])->name('admin.events.index')->middleware('auth:admin');
Route::get('/admin/events/{event}/edit', [AdminController::class, 'editEvent'])->name('admin.events.edit')->middleware('auth:admin');
Route::get('/admin/coordinators', [AdminController::class, 'coordinators'])->name('admin.coordinators.index')->middleware('auth:admin');
Route::post('/admin/coordinators', [AdminController::class, 'storeCoordinator'])->name('admin.coordinators.store')->middleware('auth:admin');
Route::get('/admin/coordinators/{coordinator}/edit', [AdminController::class, 'editCoordinator'])->name('admin.coordinators.edit')->middleware('auth:admin');
Route::put('/admin/coordinators/{coordinator}', [AdminController::class, 'updateCoordinator'])->name('admin.coordinators.update')->middleware('auth:admin');
Route::get('/admin/participants', [AdminController::class, 'participants'])->name('admin.participants.index')->middleware('auth:admin');
Route::get('/admin/participants/{participant}', [AdminController::class, 'showParticipant'])->name('admin.participants.show')->middleware('auth:admin');
Route::get('/admin/winners', [AdminController::class, 'winners'])->name('admin.winners.index')->middleware('auth:admin');
Route::get('/admin/winners/{winner}/certificate', [AdminController::class, 'showWinnerCertificate'])->name('admin.winners.certificate')->middleware('auth:admin');
Route::get('/admin/winners/{winner}/certificate/download', [AdminController::class, 'downloadWinnerCertificate'])->name('admin.winners.certificate.download')->middleware('auth:admin');
Route::post('/admin/events', [AdminController::class, 'storeEvent'])->name('admin.store-event')->middleware('auth:admin');
Route::put('/admin/events/{event}', [AdminController::class, 'updateEvent'])->name('admin.events.update')->middleware('auth:admin');
Route::delete('/admin/events/{event}', [AdminController::class, 'destroyEvent'])->name('admin.events.destroy')->middleware('auth:admin');
Route::delete('/admin/coordinators/{coordinator}', [AdminController::class, 'destroyCoordinator'])->name('admin.coordinators.destroy')->middleware('auth:admin');
Route::delete('/admin/participants/{participant}', [AdminController::class, 'destroyParticipant'])->name('admin.participants.destroy')->middleware('auth:admin');
Route::delete('/admin/winners/{winner}', [AdminController::class, 'destroyWinner'])->name('admin.winners.destroy')->middleware('auth:admin');
Route::post('/admin/declare-winner', [AdminController::class, 'declareWinner'])->name('admin.declare-winner')->middleware('auth:admin');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Team management
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/teams', [TeamController::class, 'index'])->name('admin.teams.index');
    Route::post('/admin/teams', [TeamController::class, 'store'])->name('admin.teams.store');
    Route::delete('/admin/teams/{teamMember}', [TeamController::class, 'destroy'])->name('admin.teams.destroy');

    Route::get('/admin/organizations', [OrganizationController::class, 'index'])->name('admin.organizations.index');
    Route::post('/admin/organizations', [OrganizationController::class, 'store'])->name('admin.organizations.store');
    Route::delete('/admin/organizations/{organization}', [OrganizationController::class, 'destroy'])->name('admin.organizations.destroy');
});

// Coordinator routes
Route::middleware('web')->group(function () {
    Route::get('/coordinator/login', [CoordinatorController::class, 'showLogin'])->name('coordinator.login');
    Route::post('/coordinator/login', [CoordinatorController::class, 'login'])->name('coordinator.login.submit');
    Route::get('/coordinator/register', [CoordinatorController::class, 'showRegister'])->name('coordinator.register');
    Route::post('/coordinator/register', [CoordinatorController::class, 'register'])->name('coordinator.register.submit');
    Route::get('/coordinator/participant-register', [CoordinatorController::class, 'showParticipantRegister'])->name('coordinator.participant-register')->middleware('auth:coordinator');
    Route::post('/coordinator/participant-register', [CoordinatorController::class, 'registerParticipant'])->name('coordinator.register-participant')->middleware('auth:coordinator');
    Route::get('/coordinator/dashboard', [CoordinatorController::class, 'dashboard'])->name('coordinator.dashboard')->middleware('auth:coordinator');
    Route::get('/coordinator/winners/{winner}/certificate', [CoordinatorController::class, 'showWinnerCertificate'])->name('coordinator.winners.certificate')->middleware('auth:coordinator');
    Route::get('/coordinator/winners/{winner}/certificate/download', [CoordinatorController::class, 'downloadWinnerCertificate'])->name('coordinator.winners.certificate.download')->middleware('auth:coordinator');
    Route::post('/coordinator/logout', [CoordinatorController::class, 'logout'])->name('coordinator.logout')->middleware('auth:coordinator');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public participant registration
Route::get('/participant/register', [ParticipantController::class, 'showRegister'])->name('participant.register');
Route::post('/participant/register', [ParticipantController::class, 'register'])->name('participant.register.submit');
Route::get('/participant/winners', [ParticipantController::class, 'winners'])->name('participant.winners');
Route::get('/participant/winners/{winner}/certificate/download', [ParticipantController::class, 'downloadWinnerCertificate'])->name('participant.winners.certificate.download');

require __DIR__.'/auth.php';
