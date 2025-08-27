<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin dashboard routes
Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/orders', [DashboardController::class, 'orders'])->name('admin.orders');
    
    // Routes admin pour les produits
    Route::get('/admin/products', [DashboardController::class, 'products'])->name('admin.products');
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
    
    // Routes admin pour les catégories
    Route::get('/admin/categories', [DashboardController::class, 'categories'])->name('admin.categories');
    Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
});

// Route de test temporaire
Route::get('/test-auth', function () {
    if (auth()->check()) {
        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => auth()->user()->id,
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
                'role' => auth()->user()->role,
            ]
        ]);
    }
    return response()->json(['authenticated' => false]);
})->middleware('auth');

// Route de test pour le bouton
Route::get('/test-button', function () {
    return view('test-button');
})->middleware(['auth', 'role:admin,super_admin']);

// Route de test pour toutes les routes
Route::get('/test-routes', function () {
    $routes = [
        'welcome' => route('welcome'),
        'dashboard' => route('dashboard'),
        'catalogue' => route('catalogue'),
        'login' => route('login'),
        'register' => route('register'),
        'logout' => route('logout'),
    ];

    // Routes admin (si connecté)
    if (auth()->check()) {
        $adminRoutes = [
            'admin.dashboard' => route('admin.dashboard'),
            'admin.products' => route('admin.products'),
            'admin.products.create' => route('admin.products.create'),
            'admin.categories' => route('admin.categories'),
            'admin.categories.create' => route('admin.categories.create'),
            'admin.orders' => route('admin.orders'),
        ];

        // Routes super admin
        if (auth()->user()->role === 'super_admin') {
            $adminRoutes['admin.users'] = route('admin.users');
            $adminRoutes['users.index'] = route('users.index');
        }

        // Routes client
        if (auth()->user()->role === 'client') {
            $clientRoutes = [
                'cart.show' => route('cart.show'),
                'orders.index' => route('orders.index'),
            ];
        }

        $routes = array_merge($routes, $adminRoutes ?? [], $clientRoutes ?? []);
    }

    return response()->json([
        'message' => 'Routes disponibles',
        'user' => auth()->check() ? [
            'id' => auth()->user()->id,
            'name' => auth()->user()->name,
            'role' => auth()->user()->role,
        ] : null,
        'routes' => $routes,
    ]);
})->name('test.routes');

// Users: super_admin only
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::get('/admin/users', [DashboardController::class, 'users'])->name('admin.users');
});

// Catalogue public
Route::get('/catalogue', [ProductController::class, 'index'])->name('catalogue');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Cart & Orders: client only
Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('cart', [CartController::class, 'show'])->name('cart.show');
    Route::post('cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::resource('orders', OrderController::class);
});


