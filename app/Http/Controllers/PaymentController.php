<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ConfirmPayment;
use App\Models\Order;
use App\Services\MehmedPay\MehmedPayClient;
use App\Services\MehmedPay\PaymentUnavailable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    public function start(Order $order, MehmedPayClient $gateway): RedirectResponse
    {
        Gate::authorize('pay', $order);

        try {
            return redirect()->away($gateway->createPayment($order));
        } catch (PaymentUnavailable) {
            return redirect()->route('orders.show', $order)->with('error', __('site.order.gateway_down'));
        }
    }

    /** Query values here can be forged, so only the transaction ID is used, and only to ask MehmedPay. */
    public function return(Request $request, Order $order, ConfirmPayment $confirm): RedirectResponse
    {
        Gate::authorize('view', $order);

        try {
            $confirmed = $confirm->handle((string) $request->string('transactionId'));
        } catch (PaymentUnavailable) {
            $confirmed = null;
        }

        $target = redirect()->route('orders.show', $order);

        return $confirmed?->is($order)
            ? $target
            : $target->with('error', __('site.order.not_confirmed'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        Gate::authorize('view', $order);

        return redirect()->route('orders.show', $order)->with('error', __('site.order.payment_cancelled'));
    }

    /**
     * MehmedPay does not sign its webhooks, so the body proves nothing by itself:
     * ConfirmPayment re-checks everything through the verify API.
     */
    public function webhook(Request $request, ConfirmPayment $confirm): Response
    {
        try {
            $confirm->handle((string) $request->string('transactionId'));
        } catch (PaymentUnavailable) {
            return response('Retry later', 503);
        }

        return response('OK');
    }
}
