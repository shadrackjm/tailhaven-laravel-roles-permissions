<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('animals', 'pages::animals.index')->name('animals.index');
    Route::livewire('animals/{animal}', 'pages::animals.show')->name('animals.show');
});

require __DIR__.'/settings.php';
