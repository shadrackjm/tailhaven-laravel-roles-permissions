<?php

use App\Http\Controllers\ExportDonations;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('animals', 'pages::animals.index')->name('animals.index')->can('animals.view');
    Route::livewire('animals/{animal}', 'pages::animals.show')->name('animals.show')->can('animals.view');
    Route::livewire('applications', 'pages::applications.index')->name('applications.index')->can('applications.view');
    Route::livewire('care-log', 'pages::care-log')->name('care-log')->can('care-logs.view');
    Route::livewire('donations', 'pages::donations')->name('donations')->can('donations.view');
    Route::get('donations/export', ExportDonations::class)->name('donations.export')->can('donations.export');
});

require __DIR__.'/settings.php';
