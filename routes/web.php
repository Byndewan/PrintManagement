<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\QR\QRLoginController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/qr-login', [QRLoginController::class, 'showQRLoginForm'])->name('qr.login');
    Route::get('/qr-login/{token}', [QRLoginController::class, 'verifyToken'])->name('qr.login.verify');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
    Route::get('/dashboard', function () {
        $todayOrders = \App\Models\Order::whereDate('created_at', today())->count();
        $todayRevenue = \App\Models\Order::whereDate('created_at', today())->sum('total_price');
        $processingOrders = \App\Models\Order::where('status', 'processing')->count();
        $completedOrders = \App\Models\Order::where('status', 'completed')->count();
        $pendingOrdersCount = \App\Models\Order::where('status', 'pending')->count();

        $statusCounts = [
            'pending' => \App\Models\Order::where('status', 'pending')->count(),
            'processing' => $processingOrders,
            'completed' => $completedOrders,
            'picked_up' => \App\Models\Order::where('status', 'picked_up')->count(),
        ];

        $recentOrders = \App\Models\Order::with(['user', 'items.product'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayOrders',
            'todayRevenue',
            'processingOrders',
            'completedOrders',
            'recentOrders',
            'statusCounts',
            'pendingOrdersCount'
        ));
    })->name('dashboard');

    // QR Token Generation (for operators)
    Route::post('/qr-token/generate', [QRLoginController::class, 'generateToken'])
        ->middleware('role:operator')
        ->name('qr.token.generate');

    // Products
    Route::resource('products', ProductController::class)->except(['show']);

    // Orders
    Route::resource('orders', OrderController::class)->except(['edit', 'update']);
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.status.update');

    // Reports
    Route::get('/reports', function () {
        return view('reports.index');
    })->middleware('role:admin')->name('reports.index');
});
