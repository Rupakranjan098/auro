<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\QrReviewController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminPaymentGatewayController;
use App\Http\Controllers\Admin\AdminQrReviewController;
use App\Http\Controllers\Admin\AdminTableController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminPosController;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Customer Digital Menu (Supports Table QR token: /menu/{token?}, /digital-menu/{token?})
Route::get('/menu/{token?}', [HomeController::class, 'menu'])->name('menu');
Route::get('/digital-menu/{token?}', [HomeController::class, 'menu'])->name('digital-menu');

Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/book-table', [HomeController::class, 'bookTable'])->middleware('throttle:10,1')->name('book-table');

// Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/order/place', [OrderController::class, 'placeOrder'])->middleware('throttle:15,1')->name('order.place');
Route::post('/order/place-table-order', [OrderController::class, 'placeTableOrder'])->middleware('throttle:15,1')->name('order.place-table-order');
Route::get('/order/confirmation/{orderNumber}', [OrderController::class, 'confirmation'])->name('order.confirmation');
Route::get('/order/status/{orderNumber}', [OrderController::class, 'status'])->name('order.status-check');
Route::get('/order/track', [OrderController::class, 'track'])->name('order.track');

// Payment Gateway Flow
Route::get('/payment/initiate', [PaymentController::class, 'initiate'])->name('payment.initiate');
Route::post('/payment/verify/razorpay', [PaymentController::class, 'verifyRazorpay'])->name('payment.verify.razorpay');
Route::get('/payment/verify/stripe', [PaymentController::class, 'verifyStripe'])->name('payment.verify.stripe');
Route::get('/payment/verify/cashfree', [PaymentController::class, 'verifyCashfree'])->name('payment.verify.cashfree');
Route::post('/payment/test-simulate', [PaymentController::class, 'testSimulate'])->middleware('throttle:10,1')->name('payment.test-simulate');

Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');

// Webhook endpoint (Signature verified & throttled)
Route::post('/payment/webhook/{gateway}', [PaymentWebhookController::class, 'handle'])->middleware('throttle:60,1')->name('payment.webhook');

// QR Code Review System
Route::get('/review/{code?}', [QrReviewController::class, 'showReviewPage'])->name('review.page');
Route::post('/api/review/suggest', [QrReviewController::class, 'getSuggestions'])->middleware('throttle:20,1')->name('api.review.suggest');
Route::post('/api/review/submit', [QrReviewController::class, 'submitReview'])->middleware('throttle:10,1')->name('api.review.submit');
Route::post('/api/review/track-google-click', [QrReviewController::class, 'trackGoogleClick'])->middleware('throttle:30,1')->name('api.review.track-google');
Route::get('/qr/svg/{code}', [QrReviewController::class, 'qrSvg'])->name('qr.svg');

// SEO Routes
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Admin Authentication (Strict Brute-Force Rate Limiting)
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('/admin-login', function () {
    return redirect()->route('admin.login');
});
Route::post('/admin-login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Portal (Middleware: admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // POS Terminal
    Route::get('/pos', [AdminPosController::class, 'index'])->name('admin.pos.index');
    Route::post('/pos/order', [AdminPosController::class, 'store'])->name('admin.pos.store');
    Route::get('/pos/receipt/{id}', [AdminPosController::class, 'receipt'])->name('admin.pos.receipt');

    // Menu Management
    Route::get('/menu', [AdminMenuController::class, 'index'])->name('admin.menu.index');
    Route::post('/menu/category', [AdminMenuController::class, 'storeCategory'])->name('admin.menu.category.store');
    Route::put('/menu/category/{id}', [AdminMenuController::class, 'updateCategory'])->name('admin.menu.category.update');
    Route::delete('/menu/category/{id}', [AdminMenuController::class, 'deleteCategory'])->name('admin.menu.category.delete');
    Route::post('/menu/item', [AdminMenuController::class, 'storeItem'])->name('admin.menu.item.store');
    Route::put('/menu/item/{id}', [AdminMenuController::class, 'updateItem'])->name('admin.menu.item.update');
    Route::post('/menu/item/{id}/toggle', [AdminMenuController::class, 'toggleItemAvailability'])->name('admin.menu.item.toggle');
    Route::delete('/menu/item/{id}', [AdminMenuController::class, 'deleteItem'])->name('admin.menu.item.delete');

    // Table Management & Unique QR Generator
    Route::get('/tables', [AdminTableController::class, 'index'])->name('admin.tables.index');
    Route::post('/tables', [AdminTableController::class, 'store'])->name('admin.tables.store');
    Route::post('/tables/batch', [AdminTableController::class, 'batchStore'])->name('admin.tables.batch');
    Route::put('/tables/{id}', [AdminTableController::class, 'update'])->name('admin.tables.update');
    Route::post('/tables/{id}/regenerate-qr', [AdminTableController::class, 'regenerateQr'])->name('admin.tables.regenerate-qr');
    Route::post('/tables/{id}/toggle-status', [AdminTableController::class, 'toggleStatus'])->name('admin.tables.toggle-status');
    Route::post('/tables/{id}/toggle-active', [AdminTableController::class, 'toggleActive'])->name('admin.tables.toggle-active');
    Route::delete('/tables/{id}', [AdminTableController::class, 'destroy'])->name('admin.tables.destroy');
    Route::get('/tables/{id}/qr-png', [AdminTableController::class, 'downloadPng'])->name('admin.tables.download-png');
    Route::get('/tables/{id}/standee', [AdminTableController::class, 'standee'])->name('admin.tables.standee');
    Route::get('/tables/print-all', [AdminTableController::class, 'printAll'])->name('admin.tables.print-all');
    Route::get('/tables/{tableId}/bill', [AdminOrderController::class, 'tableBill'])->name('admin.tables.bill');

    // Dedicated Table-Wise Orders & Live Polling
    Route::get('/table-orders', [AdminOrderController::class, 'tableOrders'])->name('admin.orders.table-orders');
    Route::get('/orders/live', [AdminOrderController::class, 'liveOrders'])->name('admin.orders.live');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');

    // Reservations Management
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('admin.reservations.index');
    Route::post('/reservations/{id}/status', [AdminReservationController::class, 'updateStatus'])->name('admin.reservations.update-status');

    // Payments Management & Dashboard
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
    Route::get('/payments/{id}', [AdminPaymentController::class, 'show'])->name('admin.payments.show');
    Route::post('/payments/{id}/refund', [AdminPaymentController::class, 'refund'])->name('admin.payments.refund');

    // Settings -> Payment Gateway
    Route::get('/settings/payment-gateways', [AdminPaymentGatewayController::class, 'index'])->name('admin.settings.payment-gateways');
    Route::put('/settings/payment-gateways/{id}', [AdminPaymentGatewayController::class, 'update'])->name('admin.settings.payment-gateways.update');
    Route::post('/settings/payment-gateways/{id}/default', [AdminPaymentGatewayController::class, 'setDefault'])->name('admin.settings.payment-gateways.default');
    Route::post('/settings/payment-gateways/{id}/test-connection', [AdminPaymentGatewayController::class, 'testConnection'])->name('admin.settings.payment-gateways.test');
    Route::post('/settings/payment-gateways/{id}/reset', [AdminPaymentGatewayController::class, 'reset'])->name('admin.settings.payment-gateways.reset');

    // QR Codes & Reviews Automation
    Route::get('/qr-reviews', [AdminQrReviewController::class, 'index'])->name('admin.qr-reviews.index');
    Route::post('/qr-reviews/store', [AdminQrReviewController::class, 'store'])->name('admin.qr-reviews.store');
    Route::post('/qr-reviews/batch-tables', [AdminQrReviewController::class, 'batchGenerateTables'])->name('admin.qr-reviews.batch-tables');
    Route::get('/qr-reviews/{id}/standee', [AdminQrReviewController::class, 'printStandee'])->name('admin.qr-reviews.standee');
    Route::delete('/qr-reviews/{id}', [AdminQrReviewController::class, 'destroy'])->name('admin.qr-reviews.destroy');

    // Settings & Security Logs
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings/update', [AdminSettingsController::class, 'update'])->name('admin.settings.update');
    Route::get('/settings/audit-logs', [AdminSettingsController::class, 'auditLogs'])->name('admin.settings.audit-logs');
});
