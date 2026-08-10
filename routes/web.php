<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\PreviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/category/{slug}', [ProductsController::class, 'category'])->name('products.category');
Route::get('/products/{slug}', [ProductsController::class, 'show'])->name('products.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/partners', [PartnersController::class, 'index'])->name('partners.index');
Route::get('/partners/become-distributor', [PartnersController::class, 'showDistributorForm'])->name('partners.become-distributor');
Route::post('/partners/become-distributor', [PartnersController::class, 'submitDistributorRequest'])->middleware('throttle:5,1')->name('partners.distributor-request');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'submit'])->middleware('throttle:5,1')->name('contact.submit');
Route::get('/export-distribution', [ExportController::class, 'index'])->name('export.index');
Route::get('/privacy-policy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms-of-service', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/preview/website/{page}', [PreviewController::class, 'website'])->middleware('signed')->name('preview.website');
Route::get('/preview/article/{post}', [PreviewController::class, 'post'])->middleware('signed')->name('preview.post');

Route::permanentRedirect('/process', '/about#processus')->name('process.index');
Route::permanentRedirect('/savoir-faire', '/about#savoir-faire');
Route::permanentRedirect('/actualites', '/blog');
Route::permanentRedirect('/nos-produits', '/products');
Route::permanentRedirect('/a-propos', '/about');
Route::permanentRedirect('/become-distributor', '/partners/become-distributor')->name('distributor.request');

Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/{slug}', [PageController::class, 'show'])
    ->name('page.show')
    ->where('slug', '^(?!admin|products|process|blog|partners|pages|about|contact|export-distribution|sitemap\\.xml).*$');
