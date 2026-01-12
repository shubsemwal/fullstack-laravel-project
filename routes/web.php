<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CareerJobController;


use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CertificateController;
use Illuminate\Support\Facades\Cookie;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/team', [HomeController::class, 'team'])->name('team');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/career', [HomeController::class, 'getJobs'])->name('getJobs');
Route::get('/jobs', [HomeController::class, 'getAllJobs'])->name('getAllJobs');
Route::get('/jobs/{slug}', [HomeController::class, 'showJobDetails'])->name('showJobDetails');
Route::get('/react-development', function () {
    return view('newtemp.pages.services.react-developement');
})->name('react.development');


// Route::get('/contact', function () { return view('contact'); })->name('contact');
// Route::get('/gallery',  [BlogController::class, 'gallery'])->name('gallery');
// Route::get('/about', function () { return view('about'); })->name('about');
// Route::get('/service-single', function () { return view('service-single'); })->name('service.single');
// Route::get('/services', function () { return view('services'); })->name('services');
// Route::get('/oem-odm', function () { return view('oemOdm'); })->name('oem.odm');
// Route::get('/project', function () { return view('project-single'); })->name('project.single');
// Route::get('/download-app', function () { return view('landingPage'); });
// Route::get('/terms-conditions', function () { return view('terms-Conditions'); })->name('terms.conditions');
// Route::get('/privacy-policy', function () { return view('privacy-policy'); })->name('privacy.policy');
// Route::get('/help', function () { return view('help'); })->name('help');
// Route::get('/contactus-form', function () { return view('contactUsForm'); })->name('contactus.form');

// // service pages 
// Route::get('/router-service', function () { return view('router-service-page'); })->name('router.service');
// Route::get('/mini-ups-service', function () { return view('mini-ups-service-page'); })->name('mini-ups.service');
// Route::get('/cctv-camera-service', function () { return view('cctv-camera-service-page'); })->name('cctv.camera.service');
// Route::get('/solar-camera-service', function () { return view('solar-camera-service-page'); })->name('solar.camera.service');

// Route::get('/blog', [BlogController::class, 'blog'])->name('blog');
// Route::get('/blog/{slug}', [BlogController::class, 'blogDetails'])->name('blog.details');

// Route::get('/invoices/{invoice}/download', [BlogController::class, 'download'])->name('invoices.download')->middleware('auth');
// Route::get('/invoices/{invoice}/view', [BlogController::class, 'viewInvoice'])->name('invoices.view')->middleware('auth');

// Route::get('/datasheets/by-category/search', [CertificateController::class, 'searchDatasheetProductsByCategory'])->name('datasheets.byCategory.search');
// Route::get('/manuals/by-category/search', [CertificateController::class, 'searchManualProductsByCategory'])->name('manuals.byCategory.search');
// Route::get('/get-subcategories/{categoryId}', [CertificateController::class, 'getSubcategories'])->name('get.subcategories');

// Route::get('/manuals/search', [CertificateController::class, 'searchManualProducts'])->name('manuals.search');
// Route::get('/manuals/by-product/{id}', [CertificateController::class, 'getManualTableByProduct'])->name('manuals.byProduct');
// Route::get('/datasheets/search', [CertificateController::class, 'searchDatasheetProducts'])->name('datasheets.search');
// Route::get('/datasheets/by-product/{id}', [CertificateController::class, 'getDatasheetTableByProduct'])->name('datasheets.byProduct');
// Route::prefix('downloads')->name('downloads.')->group(function () {
//     Route::get('/certificates', [CertificateController::class, 'showCertificates'])->name('certificates');
//     Route::get('/manuals', [CertificateController::class, 'showManuals'])->name('manuals');
//     Route::get('/datasheets', [CertificateController::class, 'showDatasheets'])->name('datasheets');
//     Route::get('/promotions', [CertificateController::class, 'showPromotions'])->name('promotions');
// });
// Route::get('/user-manuals', [CertificateController::class, 'showManuals'])->name('manuals');

// Route::post('/contact-submit', [ProductController::class, 'submit'])->name('contact.submit');
// Route::get('/all-products', [ProductController::class, 'showAllProducts'])->name('showAllProducts');
// Route::get('/search', [ProductController::class, 'search'])->name('search.products');
// Route::get('/product/{slug}', [ProductController::class, 'productDetalils'])->name('products.details');

// Route::prefix('{mainCategorySlug}')->name('products.')->group(function () {

//     Route::get('/', [ProductController::class, 'showByMainCategory'])
//         ->name('by-main-category');

//     Route::prefix('{categorySlug}')->group(function () {

//         Route::get('/', [ProductController::class, 'showByCategory'])
//             ->name('by-category');

//         Route::get('{subCategorySlug}', [ProductController::class, 'showBySubcategory'])
//             ->name('by-subcategory');
//     });
// });

// Route::post('/cookie-consent', function (Request $request) {
//     $consent = $request->input('consent');
//     Cookie::queue('cookie_consent', $consent, 60 * 24 * 365); 

//     return response()->json(['status' => 'saved']);
// });

// Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web','auth']], function () { UniSharp\LaravelFilemanager\Lfm::routes(); });

Route::fallback(function () {
    abort(404);
});