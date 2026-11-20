<?php

use App\Http\Controllers\ExportDonations;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('animals', 'pages::animals.index')->name('animals.index');
    Route::livewire('animals/{animal}', 'pages::animals.show')->name('animals.show');
    Route::livewire('applications', 'pages::applications.index')->name('applications.index');
    Route::livewire('care-log', 'pages::care-log')->name('care-log');
    Route::livewire('donations', 'pages::donations')->name('donations');
    Route::get('donations/export', ExportDonations::class)->name('donations.export');
});

require __DIR__.'/settings.php';
