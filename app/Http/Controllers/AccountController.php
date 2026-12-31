<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MehmedPay\MehmedPayClient;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        return view('account.index', [
            'orders' => $request->user()->orders()->latest()->paginate(15),
        ]);
    }

    public function profile(): View
    {
        return view('account.profile');
    }

    public function order(Order $order, MehmedPayClient $gateway): View
    {
        Gate::authorize('view', $order);

        return view('account.order', [
            'order' => $order->load('payments'),
            'canPay' => Gate::allows('pay', $order),
            'gatewayReady' => $gateway->isConfigured(),
        ]);
    }
}
