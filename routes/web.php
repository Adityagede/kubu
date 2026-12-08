<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomAssetsController;
use App\Http\Controllers\FacilitiesController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GambarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NearbyController;
use App\Http\Controllers\NewsAndEventController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PageErrorController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SandBoxController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SpecialOfferController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Main Router
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'post_contact'])->name('contact.store');
Route::get('/facilities', [FacilitiesController::class, 'index'])->name('facilities');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/nearby', [NearbyController::class, 'index'])->name('nearby');
Route::get('/nearby/{slug}', [NearbyController::class, 'detail'])->name('nearby_detail');
Route::get('/news-and-event', [NewsAndEventController::class, 'index'])->name('news_and_event');
Route::get('/news-and-event/{slug}', [NewsAndEventController::class, 'detail'])->name('news_and_event_detail');
Route::get('/page/{slug}', [PageController::class, 'detail'])->name('page_detail');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms');
Route::get('/room/{slug}', [RoomController::class, 'detail'])->name('room_detail');
Route::get('/special-offers', [SpecialOfferController::class, 'index'])->name('special_offer');
Route::get('/special-offer/{slug}', [SpecialOfferController::class, 'detail'])->name('special_offer_detail');
Route::get('/booking', [BookingController::class, 'index'])->name('booking');

// Custom Assets
Route::get('/assets/gp_be_config.js', [CustomAssetsController::class, 'gp_be_config'])->name('gp_be_config.js')->middleware('js_header');

// SEO (24 Nov 2026): sitemap, ringkasan untuk mesin AI, foto yang dikecilkan
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('llms');
Route::get('/gambar/{lebar}/{kode}', [GambarController::class, 'show'])->where(['lebar' => '[0-9]+', 'kode' => '[A-Za-z0-9\-_]+'])->name('gambar');

// Another Access
Route::get('/refreshcaptcha', [CaptchaController::class, 'refresh_captcha'])->name('refresh_captcha');

// SandBox Block
// For Testing Purpose Only
// Route::get('/test', [SandBoxController::class, 'index']);

// Catch Unset Route
Route::any('/{any}',function(){
    $err_status=[
        'err_code' => '404',
        'err_reason' => 'Page Not Found'
    ];
    return app(PageErrorController::class)->index($err_status['err_code'], $err_status['err_reason']);
});