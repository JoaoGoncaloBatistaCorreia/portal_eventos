<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Página inicial
Route::get('/', function () {
    return redirect()->route('events.index');
});

Route::view('/contactos', 'contact')->name('contact');

// 5.2 — Eventos (listagem e detalhes são públicos)
Route::get('/events', [EventController::class, 'index'])->name('events.index');

// 5.3 — Categorias e filtragem de eventos
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// Colocar /create antes das rotas com parâmetros {event} / {category}.
Route::middleware('auth')->group(function () {
    // 5.2.3, 5.2.4, 5.2.5 — Gestão de eventos (administrador)
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    // 5.3 — CRUD de categorias (administrador)
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // 5.4 — Compras de clientes autenticados
    Route::post('/events/{event}/buy', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
});

Route::get('/categories/{category}/events', [CategoryController::class, 'events'])
    ->name('categories.events');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Dashboard
Route::get('/dashboard', function () {

    $totalEvents = \App\Models\Event::count();

    $totalCategories = \App\Models\Category::count();

    $myTickets = \App\Models\Ticket::where(
        'client_id',
        auth()->id()
    )->count();

    return view('dashboard', compact(
        'totalEvents',
        'totalCategories',
        'myTickets'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

// Perfil do utilizador
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// Autenticação Breeze
require __DIR__.'/auth.php';
