<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\Store\CustomerAuthController;
use App\Http\Middleware\EnsureUserIsCustomer;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// PORTE D'ENTREE PRINCIPALE DE LA PLATEFORME
Route::get('/', function () {
    return view('entry');
})->name('entry');

// PAGE D'ACCUEIL DE LA BOUTIQUE
Route::get('/boutique', function () {
    $categories = Category::query()
        ->whereNull('parent_id')
        ->where('is_active', true)
        ->with([
            'children' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name');
            },
        ])
        ->orderBy('sort_order')
        ->get();

    $products = Product::query()
        ->where('status', 'published')
        ->where(function ($query) {
            $query->whereNull('published_at')
                ->orWhere('published_at', '<=', now());
        })
        ->with(['category', 'brand', 'primaryImage'])
        ->orderByDesc('is_featured')
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->limit(8)
        ->get();

    return view('home', compact('categories', 'products'));
})->name('home');

// PAGES PUBLIQUES DE LA BOUTIQUE
Route::get('/produits', [StoreController::class, 'products'])
    ->name('store.products');

Route::get('/produit/{product:slug}', [StoreController::class, 'showProduct'])
    ->name('store.product');

Route::get('/categories', [StoreController::class, 'categories'])
    ->name('store.categories');

Route::get('/categories/{category:slug}', [StoreController::class, 'category'])
    ->name('store.category');

Route::get('/promotions', [StoreController::class, 'promotions'])
    ->name('store.promotions');

Route::get('/contact', [StoreController::class, 'contact'])
    ->name('store.contact');

Route::get('/mon-compte', [StoreController::class, 'account'])
    ->middleware(EnsureUserIsCustomer::class)
    ->name('store.account');

Route::get('/panier', [StoreController::class, 'cart'])
    ->name('store.cart');

// AUTHENTIFICATION CLIENT
Route::get('/inscription', [CustomerAuthController::class, 'showRegister'])
    ->name('store.register');

Route::post('/inscription', [CustomerAuthController::class, 'register'])
    ->middleware('throttle:5,1')
    ->name('store.register.submit');

Route::get('/connexion', [CustomerAuthController::class, 'showLogin'])
    ->name('store.login');

Route::post('/connexion', [CustomerAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('store.login.submit');

Route::post('/deconnexion', [CustomerAuthController::class, 'logout'])
    ->middleware(EnsureUserIsCustomer::class)
    ->name('store.logout');

Route::get('/mot-de-passe-oublie', [CustomerAuthController::class, 'showForgotPassword'])
    ->name('store.password.request');

Route::post('/mot-de-passe-oublie', [CustomerAuthController::class, 'sendResetLink'])
    ->middleware('throttle:5,1')
    ->name('store.password.email');

Route::get('/reinitialiser-mot-de-passe/{token}', [CustomerAuthController::class, 'showResetPassword'])
    ->name('password.reset');

Route::post('/reinitialiser-mot-de-passe', [CustomerAuthController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('store.password.update');

// AUTHENTIFICATION ET ADMINISTRATION
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::middleware([
        'auth',
        \App\Http\Middleware\EnsureUserIsAdmin::class
    ])->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // GESTION DU STOCK
        Route::get('/stock', [StockController::class, 'index'])
            ->name('stock.index');

        Route::get('/stock/mouvements', [StockController::class, 'movements'])
            ->name('stock.movements');

        Route::post('/stock/mouvements', [StockController::class, 'storeMovement'])
            ->middleware('throttle:30,1')
            ->name('stock.movements.store');

        // GESTION DU CATALOGUE PRODUITS
        Route::resource('products', ProductController::class)
            ->except(['show']);

        // GESTION DES PHOTOS DES PRODUITS
        Route::post(
            '/products/{product}/images/{image}/primary',
            [ProductController::class, 'setPrimaryImage']
        )->name('products.images.primary');

        Route::delete(
            '/products/{product}/images/{image}',
            [ProductController::class, 'destroyImage']
        )->name('products.images.destroy');

        // GESTION DES CATEGORIES
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        Route::post('/categories/{category}/toggle', [CategoryController::class, 'toggle'])
            ->name('categories.toggle');

        // GESTION DES MARQUES
        Route::resource('brands', BrandController::class)
            ->except(['show', 'destroy']);

        Route::post('/brands/{brand}/toggle', [BrandController::class, 'toggle'])
            ->name('brands.toggle');


        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
});
