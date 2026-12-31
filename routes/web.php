<?php

declare(strict_types=1);

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::name('bn.')->middleware('locale:bn')->group(__DIR__.'/public.php');
Route::prefix('en')->name('en.')->middleware('locale:en')->group(__DIR__.'/public.php');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/locale/{locale}', function (string $locale): RedirectResponse {
    session(['locale' => $locale]);

    return auth()->check() ? redirect()->route('account') : redirect()->route('login');
})->whereIn('locale', ['bn', 'en'])->name('locale');

Route::middleware(['locale', 'auth'])->group(function (): void {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::get('/orders/{order}', [AccountController::class, 'order'])->name('orders.show');

    Route::get('/checkout/{package}', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('/checkout/{package}', [CheckoutController::class, 'store'])->middleware('throttle:checkout')->name('checkout.store');

    Route::post('/orders/{order}/pay', [PaymentController::class, 'start'])->middleware('throttle:checkout')->name('payments.start');
    Route::get('/orders/{order}/payment/return', [PaymentController::class, 'return'])->middleware('throttle:checkout')->name('payments.return');
    Route::get('/orders/{order}/payment/cancel', [PaymentController::class, 'cancel'])->name('payments.cancel');
});

Route::post('/webhooks/mehmedpay', [PaymentController::class, 'webhook'])->middleware('throttle:webhooks')->name('webhooks.mehmedpay');
