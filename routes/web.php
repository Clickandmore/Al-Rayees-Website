<?php

use App\Http\Controllers\site\CompanyController;
use App\Http\Controllers\site\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| المسارات مكتوبة بلا سابقة لغة: العربية على الرابط المجرّد والإنجليزية تحت
| /en، و LocalePathPrefix ينزع السابقة قبل الوصول إلى هنا.
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/companies/{slug}', [CompanyController::class, 'show'])
    ->whereIn('slug', array_keys(config('companies', [])))
    ->name('company');

// عناوين النموذج الأولي القديمة (index.html، charcoal.html، ...) تُحوَّل إلى الجديدة.
Route::get('/index.html', fn () => redirect()->route('home', [], 301));
Route::get('/{slug}.html', fn (string $slug) => redirect()->route('company', $slug, 301))
    ->whereIn('slug', array_keys(config('companies', [])));
