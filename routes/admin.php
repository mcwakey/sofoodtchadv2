<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProcessStepController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\DistributorRequestController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\LegalController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\WebsiteContentController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Auth\AdminAuthController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Routes for the admin panel. All routes are prefixed with /admin
| and protected by the admin middleware.
|
*/

// Guest admin routes (login)
Route::middleware('guest')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
});

// Authenticated admin routes
Route::middleware('admin')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('admin.dashboard');
    Route::get('dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('admin.dashboard.index');

    // Logout
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('website/{page}', [WebsiteContentController::class, 'edit'])->whereIn('page', ['homepage', 'about', 'export'])->name('admin.website.edit');
    Route::put('website/{page}', [WebsiteContentController::class, 'update'])->whereIn('page', ['homepage', 'about', 'export'])->name('admin.website.update');
    Route::get('website/{page}/preview', [WebsiteContentController::class, 'preview'])->whereIn('page', ['homepage', 'about', 'export'])->name('admin.website.preview');
    Route::get('contact-location', [LocationController::class, 'edit'])->middleware('permission:settings.manage')->name('admin.location.edit');
    Route::put('contact-location', [LocationController::class, 'update'])->middleware('permission:settings.manage')->name('admin.location.update');
    Route::get('search', [SearchController::class, 'index'])->name('admin.search.index');
    Route::get('translations', [TranslationController::class, 'index'])->middleware('permission:translations.manage')->name('admin.translations.index');
    Route::get('translations/{type}/{id}', [TranslationController::class, 'edit'])->middleware('permission:translations.manage')->name('admin.translations.edit');
    Route::put('translations/{type}/{id}', [TranslationController::class, 'update'])->middleware('permission:translations.manage')->name('admin.translations.update');
    Route::get('activity', [ActivityController::class, 'index'])->middleware('permission:activity.view')->name('admin.activity.index');
    Route::post('revisions/{revision}/restore', [ActivityController::class, 'restore'])->middleware('permission:activity.view')->name('admin.revisions.restore');
    Route::get('seo', [SeoController::class, 'edit'])->middleware('permission:seo.manage')->name('admin.seo.edit');
    Route::put('seo', [SeoController::class, 'update'])->middleware('permission:seo.manage')->name('admin.seo.update');
    Route::resource('redirects', RedirectController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('permission:seo.manage')
        ->names([
            'index' => 'admin.redirects.index',
            'store' => 'admin.redirects.store',
            'update' => 'admin.redirects.update',
            'destroy' => 'admin.redirects.destroy',
        ]);

    // User management (admin only)
    Route::middleware(['role:admin', 'permission:users.manage'])->group(function () {
        Route::resource('users', UserController::class)->except('show')->names([
            'index' => 'admin.users.index',
            'create' => 'admin.users.create',
            'store' => 'admin.users.store',
            'edit' => 'admin.users.edit',
            'update' => 'admin.users.update',
            'destroy' => 'admin.users.destroy',
        ]);

        Route::resource('roles', RoleController::class)->except('show')->names([
            'index' => 'admin.roles.index',
            'create' => 'admin.roles.create',
            'store' => 'admin.roles.store',
            'edit' => 'admin.roles.edit',
            'update' => 'admin.roles.update',
            'destroy' => 'admin.roles.destroy',
        ]);
    });

    // Page management (admin and editor)
    Route::resource('pages', PageController::class)->names([
        'index' => 'admin.pages.index',
        'create' => 'admin.pages.create',
        'store' => 'admin.pages.store',
        'show' => 'admin.pages.show',
        'edit' => 'admin.pages.edit',
        'update' => 'admin.pages.update',
        'destroy' => 'admin.pages.destroy',
    ])->middleware('permission:about.manage');

    // Page sections management
    Route::post('pages/{page}/sections', [PageSectionController::class, 'store'])
        ->middleware('permission:about.manage')->name('admin.pages.sections.store');
    Route::put('pages/{page}/sections/{section}', [PageSectionController::class, 'update'])
        ->middleware('permission:about.manage')->name('admin.pages.sections.update');
    Route::delete('pages/{page}/sections/{section}', [PageSectionController::class, 'destroy'])
        ->middleware('permission:about.manage')->name('admin.pages.sections.destroy');
    Route::post('pages/{page}/sections/reorder', [PageSectionController::class, 'reorder'])
        ->middleware('permission:about.manage')->name('admin.pages.sections.reorder');

    // Category management
    Route::resource('categories', CategoryController::class)->except('show')->names([
        'index' => 'admin.categories.index',
        'create' => 'admin.categories.create',
        'store' => 'admin.categories.store',
        'edit' => 'admin.categories.edit',
        'update' => 'admin.categories.update',
        'destroy' => 'admin.categories.destroy',
    ])->middleware('permission:products.manage');

    // Product management
    Route::resource('products', ProductController::class)->names([
        'index' => 'admin.products.index',
        'create' => 'admin.products.create',
        'store' => 'admin.products.store',
        'show' => 'admin.products.show',
        'edit' => 'admin.products.edit',
        'update' => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ])->middleware('permission:products.manage');

    // Product images
    Route::post('products/{product}/images', [ProductController::class, 'addImage'])
        ->middleware('permission:products.manage')->name('admin.products.images.store');
    Route::delete('products/{product}/images/{image}', [ProductController::class, 'deleteImage'])
        ->middleware('permission:products.manage')->name('admin.products.images.destroy');

    // Product sizes
    Route::post('products/{product}/sizes', [ProductController::class, 'addSize'])
        ->middleware('permission:products.manage')->name('admin.products.sizes.store');
    Route::delete('products/{product}/sizes/{size}', [ProductController::class, 'deleteSize'])
        ->middleware('permission:products.manage')->name('admin.products.sizes.destroy');

    // Process steps management
    Route::resource('process-steps', ProcessStepController::class)->except('show')->names([
        'index' => 'admin.process-steps.index',
        'create' => 'admin.process-steps.create',
        'store' => 'admin.process-steps.store',
        'edit' => 'admin.process-steps.edit',
        'update' => 'admin.process-steps.update',
        'destroy' => 'admin.process-steps.destroy',
    ])->middleware('permission:process.manage');

    // Posts management
    Route::resource('posts', PostController::class)->names([
        'index' => 'admin.posts.index',
        'create' => 'admin.posts.create',
        'store' => 'admin.posts.store',
        'show' => 'admin.posts.show',
        'edit' => 'admin.posts.edit',
        'update' => 'admin.posts.update',
        'destroy' => 'admin.posts.destroy',
    ])->middleware('permission:articles.manage');
    Route::get('posts/{post}/preview', [PostController::class, 'preview'])->middleware('permission:articles.manage')->name('admin.posts.preview');

    // Post images
    Route::post('posts/{post}/images', [PostController::class, 'addImage'])
        ->middleware('permission:articles.manage')->name('admin.posts.images.store');
    Route::delete('posts/{post}/images/{image}', [PostController::class, 'deleteImage'])
        ->middleware('permission:articles.manage')->name('admin.posts.images.destroy');

    // Partners management
    Route::resource('partners', PartnerController::class)->except('show')->names([
        'index' => 'admin.partners.index',
        'create' => 'admin.partners.create',
        'store' => 'admin.partners.store',
        'edit' => 'admin.partners.edit',
        'update' => 'admin.partners.update',
        'destroy' => 'admin.partners.destroy',
    ])->middleware('permission:partners.manage');

    // Distributor requests management
    Route::resource('distributor-requests', DistributorRequestController::class)->names([
        'index' => 'admin.distributor-requests.index',
        'show' => 'admin.distributor-requests.show',
        'update' => 'admin.distributor-requests.update',
        'destroy' => 'admin.distributor-requests.destroy',
    ])->except(['create', 'store', 'edit'])->middleware('permission:enquiries.manage');
    Route::get('distributor-requests-export', [DistributorRequestController::class, 'export'])
        ->middleware('permission:enquiries.manage')->name('admin.distributor-requests.export');

    // Media management
    Route::resource('media', MediaController::class)->names([
        'index' => 'admin.media.index',
        'create' => 'admin.media.create',
        'store' => 'admin.media.store',
        'show' => 'admin.media.show',
        'edit' => 'admin.media.edit',
        'update' => 'admin.media.update',
        'destroy' => 'admin.media.destroy',
    ])->middleware('permission:media.manage');
    Route::get('media-picker', [MediaController::class, 'picker'])->middleware('permission:media.manage')->name('admin.media.picker');
    Route::post('media/bulk-delete', [MediaController::class, 'bulkDelete'])->middleware('permission:media.manage')->name('admin.media.bulk-delete');

    // Contact messages management
    Route::get('messages', [ContactMessageController::class, 'index'])->middleware('permission:enquiries.manage')->name('admin.messages.index');
    Route::get('messages/{message}', [ContactMessageController::class, 'show'])->middleware('permission:enquiries.manage')->name('admin.messages.show');
    Route::put('messages/{message}', [ContactMessageController::class, 'update'])->middleware('permission:enquiries.manage')->name('admin.messages.update');
    Route::post('messages/{message}/toggle-read', [ContactMessageController::class, 'toggleRead'])->middleware('permission:enquiries.manage')->name('admin.messages.toggle-read');
    Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->middleware('permission:enquiries.manage')->name('admin.messages.destroy');

    Route::middleware('permission:homepage.manage')->group(function () {
        Route::get('hero', [HeroController::class, 'index'])->name('admin.hero.index');
        Route::put('hero', [HeroController::class, 'update'])->name('admin.hero.update');
        Route::post('hero/delete-slide', [HeroController::class, 'deleteSlide'])->name('admin.hero.delete-slide');
    });

    // Settings management (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('admin.settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('admin.settings.update');
        Route::post('settings/remove-image', [SettingController::class, 'removeImage'])->name('admin.settings.remove-image');
        Route::get('settings/create', [SettingController::class, 'create'])->name('admin.settings.create');
        Route::post('settings', [SettingController::class, 'store'])->name('admin.settings.store');
        Route::get('settings/{setting}/edit', [SettingController::class, 'edit'])->name('admin.settings.edit');
        Route::put('settings/{setting}', [SettingController::class, 'updateSetting'])->name('admin.settings.update-setting');
        Route::delete('settings/{setting}', [SettingController::class, 'destroy'])->name('admin.settings.destroy');

        // Legal pages management
        Route::get('legal/privacy', [LegalController::class, 'editPrivacy'])->name('admin.legal.privacy');
        Route::put('legal/privacy', [LegalController::class, 'updatePrivacy'])->name('admin.legal.privacy.update');
        Route::get('legal/terms', [LegalController::class, 'editTerms'])->name('admin.legal.terms');
        Route::put('legal/terms', [LegalController::class, 'updateTerms'])->name('admin.legal.terms.update');
    });
});
