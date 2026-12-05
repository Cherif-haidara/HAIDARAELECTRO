<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Store\CustomerAuthController;
use App\Http\Controllers\Store\CustomerOrderController;
use App\Http\Controllers\Store\CheckoutController;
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

Route::get('/a-propos', [StoreController::class, 'about'])
    ->name('store.about');

Route::get('/livraison', [StoreController::class, 'delivery'])
    ->name('store.delivery');

Route::get('/conditions-generales', [StoreController::class, 'terms'])
    ->name('store.terms');

Route::get('/contact', [StoreController::class, 'contact'])
    ->name('store.contact');

Route::get('/aide', [StoreController::class, 'help'])
    ->name('store.help');


Route::post('/contact', [StoreController::class, 'sendContactMessage'])
    ->middleware('throttle:5,1')
    ->name('store.contact.send');

Route::get('/mon-compte', [StoreController::class, 'account'])
    ->middleware(EnsureUserIsCustomer::class)
    ->name('store.account');

Route::get('/mon-compte/commandes', [CustomerOrderController::class, 'index'])
    ->middleware(EnsureUserIsCustomer::class)
    ->name('store.orders.index');

Route::get('/mon-compte/commandes/{order}/document', [CustomerOrderController::class, 'downloadDocument'])
    ->whereNumber('order')
    ->middleware(EnsureUserIsCustomer::class)
    ->name('store.orders.document');

Route::get('/mon-compte/commandes/{order}', [CustomerOrderController::class, 'show'])
    ->whereNumber('order')
    ->middleware(EnsureUserIsCustomer::class)
    ->name('store.orders.show');


// GESTION DU PANIER
Route::get('/panier', [CartController::class, 'index'])
    ->name('store.cart');

Route::post('/panier/ajouter/{product}', [CartController::class, 'add'])
    ->name('store.cart.add');

Route::post('/panier/{product}/modifier', [CartController::class, 'update'])
    ->name('store.cart.update');

Route::delete('/panier/{product}/supprimer', [CartController::class, 'remove'])
    ->name('store.cart.remove');

// COMMANDE ET PAIEMENT A LA LIVRAISON
Route::get('/commande', [CheckoutController::class, 'index'])
    ->name('store.checkout');

Route::post('/commande', [CheckoutController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('store.checkout.store');

Route::match(['GET', 'POST'], '/commande/proposition/{orderNumber}', [CheckoutController::class, 'shippingQuote'])
    ->middleware(['signed:relative', 'throttle:10,1'])
    ->name('store.checkout.quote');

Route::get('/commande/confirmation/{orderNumber}', [CheckoutController::class, 'success'])
    ->middleware('signed:relative')
    ->name('store.checkout.success');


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

        // GESTION DES COMMANDES
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}/pdf', [OrderController::class, 'downloadPdf'])
            ->whereNumber('order')
            ->name('orders.pdf');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->whereNumber('order')
            ->name('orders.show');

        // GESTION DES PAIEMENTS
        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/{payment}', [PaymentController::class, 'show'])
            ->whereNumber('payment')
            ->name('payments.show');

        // GESTION DES LIVRAISONS
        Route::get('/deliveries', [DeliveryController::class, 'index'])
            ->name('deliveries.index');

        Route::get('/deliveries/{delivery}', [DeliveryController::class, 'show'])
            ->whereNumber('delivery')
            ->name('deliveries.show');

        // ACTIONS DE GESTION DES COMMANDES
        Route::post('/orders/{order}/shipping-fee', [OrderController::class, 'setShippingFee'])
            ->whereNumber('order')->name('orders.shipping-fee');

        Route::post('/orders/{order}/confirm', [OrderController::class, 'confirm'])
            ->whereNumber('order')->name('orders.confirm');

        Route::post('/orders/{order}/prepare', [OrderController::class, 'prepare'])
            ->whereNumber('order')->name('orders.prepare');

        Route::post('/orders/{order}/ship', [OrderController::class, 'ship'])
            ->whereNumber('order')->name('orders.ship');

        Route::post('/orders/{order}/deliver', [OrderController::class, 'deliver'])
            ->whereNumber('order')->name('orders.deliver');

        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
            ->whereNumber('order')->name('orders.cancel');

        Route::post('/orders/{order}/collect-cash', [OrderController::class, 'collectCash'])
            ->whereNumber('order')->name('orders.collect-cash');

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
