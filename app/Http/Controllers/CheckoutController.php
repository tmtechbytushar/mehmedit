<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Package;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    public function create(Package $package): View
    {
        $this->ensureAvailable($package);

        return view('account.checkout', ['package' => $package]);
    }

    public function store(CheckoutRequest $request, Package $package): RedirectResponse
    {
        $this->ensureAvailable($package);

        // Title and price are copied from the database, never from the request.
        $order = Order::create([
            'user_id' => $request->user()->id,
            'service_id' => $package->service_id,
            'package_id' => $package->id,
            'title' => $package->service->t('name').': '.$package->t('name'),
            'amount_minor' => $package->price_minor,
            'currency' => $package->currency,
            'contact_phone' => $request->validated('contact_phone'),
            'note' => $request->validated('note'),
        ]);

        return redirect()->route('orders.show', $order);
    }

    private function ensureAvailable(Package $package): void
    {
        abort_unless($package->is_active && $package->service->is_active && $package->price_minor > 0, 404);
    }
}
