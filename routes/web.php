<?php

use App\Http\Controllers\ReceiptPdfController;
use App\Http\Controllers\SeoController;
use App\Livewire\Client;
use App\Livewire\ComplaintBook;
use App\Livewire\Landing;
use App\Livewire\PrivacyPolicy;
use App\Livewire\Staff;
use Illuminate\Support\Facades\Route;

// Landing pública.
Route::livewire('/', Landing::class)->name('home');

// Páginas legales.
Route::livewire('/libro-de-reclamaciones', ComplaintBook::class)->name('complaints.create');
Route::livewire('/politica-de-privacidad', PrivacyPolicy::class)->name('privacy');

// SEO.
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Portal de clientas (Club Benya).
Route::middleware(['auth', 'role:client'])->prefix('mi-cuenta')->name('client.')->group(function () {
    Route::livewire('/', Client\Dashboard::class)->name('dashboard');
    Route::livewire('/sesiones', Client\Appointments::class)->name('appointments');
    Route::livewire('/progreso', Client\Progress::class)->name('progress');
    Route::livewire('/recibos', Client\Receipts::class)->name('receipts');
    Route::livewire('/beneficios', Client\Benefits::class)->name('benefits');
    Route::livewire('/cuidados', Client\CareGuides::class)->name('care');
});

// Panel del spa (personal y administración).
Route::middleware(['auth', 'role:staff,admin'])->prefix('panel')->name('panel.')->group(function () {
    Route::livewire('/', Staff\Agenda::class)->name('agenda');
    Route::livewire('/clientas', Staff\Clients::class)->name('clients');
    Route::livewire('/consultas', Staff\Inquiries::class)->name('inquiries');
    Route::livewire('/reclamaciones', Staff\Complaints::class)->name('complaints');

    Route::middleware('can:manage-site')->group(function () {
        Route::livewire('/precios', Staff\Prices::class)->name('prices');
        Route::livewire('/imagenes', Staff\Images::class)->name('images');
        Route::livewire('/contacto', Staff\ContactSettings::class)->name('contact');
    });
});

// Recibo en PDF (la clienta dueña o el personal).
Route::middleware('auth')->get('/recibos/{receipt}/pdf', ReceiptPdfController::class)->name('receipts.pdf');
