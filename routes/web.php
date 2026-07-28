<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\FavoriteController;
use App\Services\WorldBankService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/countries/sync',[CountryController::class,'sync'])
    ->middleware(['auth']);

Route::get('/countries', [CountryController::class, 'index'])
    ->middleware(['auth'])
    ->name('countries.index');

Route::middleware('auth')->group(function () {

    Route::get('/countries', [CountryController::class, 'index'])
        ->name('countries.index');

    Route::get('/countries/sync', [CountryController::class, 'sync'])
        ->name('countries.sync');
    
    Route::get('/countries/{country}', [CountryController::class, 'show'])
        ->name('countries.show');

    Route::get('/worldbank/sync', function (WorldBankService $worldBank) {
        $worldBank->sync();

        return 'World Bank Sync selesai.';
    })->name('worldbank.sync');

    Route::get('/weather', [WeatherController::class, 'index'])
        ->name('weather.index');

    Route::get('/weather/sync', [WeatherController::class, 'sync'])
        ->name('weather.sync');

    Route::get('/currency', [CurrencyController::class, 'index'])
        ->name('currency.index');

    Route::get('/currency/sync', [CurrencyController::class, 'sync'])
        ->name('currency.sync');

    Route::get('/news', [NewsController::class, 'index'])
        ->name('news.index');

    Route::get('/news/sync', [NewsController::class, 'sync'])
        ->name('news.sync');

    Route::get('/risk', [RiskController::class, 'index'])
        ->name('risk.index');

    Route::get('/risk/sync', [RiskController::class, 'sync'])
        ->name('risk.sync');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/ports', [PortController::class, 'index'])
        ->name('ports.index');

    Route::get('/ports/sync', [PortController::class, 'sync'])
        ->name('ports.sync');
        
    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');
    
    Route::get('/comparison', [ComparisonController::class, 'index'])
        ->name('comparison.index');

    Route::get('/comparison/{id}', [ComparisonController::class, 'show'])
        ->name('comparison.show');

    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::post('/favorites/{id}', [FavoriteController::class, 'store'])
        ->name('favorites.store');

    Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy'])
        ->name('favorites.destroy');
});

require __DIR__.'/auth.php';
