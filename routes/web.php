<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MangaCatalogController;
use App\Http\Controllers\QuoteCatalogController;
use App\Http\Controllers\OfferContentController;
use App\Http\Controllers\ApproveContentController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DeleteContentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TagGenreController;


use Illuminate\Support\Facades\Route;

// ── Общедоступное ────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/catalog-manga', [CatalogController::class, 'mangaIndex'])->name('manga.catalog');
Route::get('/catalog-quote', [CatalogController::class, 'quoteIndex'])->name('quote.catalog');

Route::view('/not-found', 'not-found')->name('not-found');

// ── Гостям ───────────────────────────────────────────────────────
Route::middleware(['guest', 'throttle:60,1'])->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.show');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    //Route::get('/email/verify/{id}/{hash}', [RegisterController::class, 'verify'])
    //    ->middleware(['signed'])
    //    ->name('register.verify');

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.show');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

// ── Только авторизованным ────────────────────────────────────────
Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Предложение контента
    Route::get('/offer-content', [OfferContentController::class, 'index'])
        ->name('offer.content');
    Route::get('/offer/manga', [OfferContentController::class, 'createManga'])
        ->name('offer.manga.create');
    Route::post('/offer/manga', [OfferContentController::class, 'storeManga'])
        ->name('offer.manga.store');
    Route::get('/offer/quote', [OfferContentController::class, 'createQuote'])
        ->name('offer.quote.create');
    Route::post('/offer/quote', [OfferContentController::class, 'storeQuote'])
        ->name('offer.quote.store');

    // ── Личный кабинет: user и moderator, админ не проходит ──
    Route::middleware(['role:user,moderator', 'throttle:60,1'])->group(function () {
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Личный кабинет: каталоги манги
        Route::get('/account-manga', [MangaCatalogController::class, 'index'])
            ->name('account.manga');
        Route::post('/manga-catalogs', [MangaCatalogController::class, 'store'])
            ->name('manga-catalog.store');
        Route::patch('/manga-catalogs/{catalog}', [MangaCatalogController::class, 'update'])
            ->name('manga-catalog.update');
        Route::delete('/manga-catalogs/{catalog}', [MangaCatalogController::class, 'destroy'])
            ->name('manga-catalog.destroy');
        Route::post('/manga-catalogs/{catalog}/mangas/{manga}', [MangaCatalogController::class, 'attachManga'])
            ->name('manga-catalog.mangas.attach');
        Route::delete('/manga-catalogs/{catalog}/mangas/{manga}', [MangaCatalogController::class, 'detachManga'])
            ->name('manga-catalog.mangas.detach');

        // Личный кабинет: каталоги цитат
        Route::get('/account-quote', [QuoteCatalogController::class, 'index'])
            ->name('account.quote');
        Route::post('/quote-catalogs', [QuoteCatalogController::class, 'store'])
            ->name('quote-catalog.store');
        Route::patch('/quote-catalogs/{catalog}', [QuoteCatalogController::class, 'update'])
            ->name('quote-catalog.update');
        Route::delete('/quote-catalogs/{catalog}', [QuoteCatalogController::class, 'destroy'])
            ->name('quote-catalog.destroy');
        Route::post('/quote-catalogs/{catalog}/quotes/{quote}', [QuoteCatalogController::class, 'attachQuote'])
            ->name('quote-catalog.quotes.attach');
        Route::delete('/quote-catalogs/{catalog}/quotes/{quote}', [QuoteCatalogController::class, 'detachQuote'])
            ->name('quote-catalog.quotes.detach');

    });

    // ── Только модераторам и админам (без изменений) ─────────────
    Route::middleware(['role:moderator,admin', 'throttle:60,1'])->group(function () {
        Route::get('/approve-content', [ApproveContentController::class, 'index'])
            ->name('approve.content');
        Route::patch('/approve-content/manga/{manga}/approve', [ApproveContentController::class, 'approveManga'])
            ->name('approve.manga.approve');
        Route::patch('/approve-content/manga/{manga}/reject', [ApproveContentController::class, 'rejectManga'])
            ->name('approve.manga.reject');
        Route::patch('/approve-content/quote/{quote}/approve', [ApproveContentController::class, 'approveQuote'])
            ->name('approve.quote.approve');
        Route::patch('/approve-content/quote/{quote}/reject', [ApproveContentController::class, 'rejectQuote'])
            ->name('approve.quote.reject');
    });

    Route::middleware(['role:admin', 'throttle:60,1'])->group(function () {
        Route::delete('/mangas/{manga}', [DeleteContentController::class, 'destroyManga'])->name('manga.destroy');
        Route::delete('/quotes/{quote}', [DeleteContentController::class, 'destroyQuote'])->name('quote.destroy');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'toggleRole'])->name('users.role');

        Route::get('/taxonomies', [TagGenreController::class, 'index'])->name('taxonomies.index');
        Route::post('/tags', [TagGenreController::class, 'storeTag'])->name('tags.store');
        Route::delete('/tags/{tag}', [TagGenreController::class, 'destroyTag'])->name('tags.destroy');
        Route::post('/genres', [TagGenreController::class, 'storeGenre'])->name('genres.store');
        Route::delete('/genres/{genre}', [TagGenreController::class, 'destroyGenre'])->name('genres.destroy');
    });

});

