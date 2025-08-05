<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\QR\QRLoginController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/qr-login', [QRLoginController::class, 'showQRLoginForm'])->name('qr.login');
    Route::get('/qr-login/{token}', [QRLoginController::class, 'verifyToken'])->name('qr.login.verify');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
    Route::get('/dashboard', function () {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())->sum('total_price');

        $yesterdayOrders = Order::whereDate('created_at', today()->subDay())->count();
        $yesterdayRevenue = Order::whereDate('created_at', today()->subDay())->sum('total_price');

        $todayOrdersPercentageChange = $yesterdayOrders > 0 ? (($todayOrders - $yesterdayOrders) / $yesterdayOrders) * 100 : 0;

        $todayRevenuePercentageChange = $yesterdayRevenue > 0 ? (($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100 : 0;

        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $pickedUpOrders = Order::where('status', 'picked_up')->count();

        $processingOrdersYesterday = Order::where('status', 'processing')
            ->whereDate('created_at', today()->subDay())
            ->count();
        $completedOrdersYesterday = Order::where('status', 'completed')
            ->whereDate('created_at', today()->subDay())
            ->count();

        $processingOrdersPercentageChange = $processingOrdersYesterday > 0 ? (($processingOrders - $processingOrdersYesterday) / $processingOrdersYesterday) * 100 : 0;

        $completedOrdersPercentageChange = $completedOrdersYesterday > 0 ? (($completedOrders - $completedOrdersYesterday) / $completedOrdersYesterday) * 100 : 0;

        $statusCounts = [
            'pending' => $pendingOrdersCount,
            'processing' => $processingOrders,
            'completed' => $completedOrders,
            'picked_up' => $pickedUpOrders,
        ];

        $revenueChartLabels = [];
        $revenueChartData = [];

        foreach (range(6, 0) as $i) {
            $date = now()->subDays($i);
            $revenueChartLabels[] = $date->format('D'); // e.g., Mon, Tue
            $revenueChartData[] = Order::whereDate('created_at', $date)->sum('total_price');
        }

        // Recent orders
        $recentOrders = Order::latest()->take(5)->get();

        return view('dashboard', compact('todayOrders', 'todayRevenue', 'todayOrdersPercentageChange', 'todayRevenuePercentageChange', 'processingOrders', 'completedOrders', 'processingOrdersPercentageChange', 'completedOrdersPercentageChange', 'recentOrders', 'statusCounts', 'pendingOrdersCount', 'revenueChartLabels', 'revenueChartData'));
    })->name('dashboard');

    // QR Token Generation (for operators)
    Route::post('/qr-token/generate', [QRLoginController::class, 'generateToken'])
        ->middleware('role:operator')
        ->name('qr.token.generate');

    // Products
    Route::resource('products', ProductController::class)->except(['show']);

    // Orders
    Route::resource('orders', OrderController::class)->except(['edit', 'update']);
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status.update');

    // Reports
    Route::get('/reports', function () {
        return view('reports.index');
    })
        ->middleware('role:admin')
        ->name('reports.index');
});
