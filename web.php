<?php

use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BusinessController::class, 'index'])->name('dashboard');
Route::resource('businesses', BusinessController::class)->only(['index', 'create', 'store', 'show']);
Route::post('/businesses/{business}/documents', [DocumentController::class, 'store'])->name('documents.store');
Route::post('/businesses/{business}/generate', [WebsiteController::class, 'generate'])->name('websites.generate');
Route::get('/businesses/{business}/studio', [WebsiteController::class, 'edit'])->name('websites.edit');
Route::put('/websites/{website}/sections/{section}', [WebsiteController::class, 'updateSection'])->name('sections.update');
Route::post('/websites/{website}/sections/{section}/regenerate', [WebsiteController::class, 'regenerateSection'])->name('sections.regenerate');
Route::post('/websites/{website}/publish', [WebsiteController::class, 'publish'])->name('websites.publish');
Route::get('/site/{slug}', [WebsiteController::class, 'publicShow'])->name('websites.public');
