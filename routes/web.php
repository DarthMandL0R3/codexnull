<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'dashboard')->name('dashboard');

    Route::prefix('snapshots')->name('snapshots.')->group(function () {
        Route::livewire('/', 'snapshots.index')->name('index');
        Route::livewire('/import', 'snapshots.import')->name('import');
        Route::livewire('/{snapshot}', 'snapshots.show')->name('show');
    });

    Route::prefix('deletions')->name('deletions.')->group(function () {
        Route::livewire('/', 'deletions.index')->name('index');
        Route::livewire('/{deletionRequest}', 'deletions.show')->name('show');
    });

    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::livewire('/', 'tickets.index')->name('index');
        Route::livewire('/{serviceNowTicket}', 'tickets.show')->name('show');
    });

    Route::livewire('settings/management', 'settings.index')->name('settings.index');
});

Route::get('/approve/{token}', function (string $token) {
    return 'Approval page - coming soon. Token: '.$token;
})->name('approval.show');

require __DIR__.'/settings.php';
