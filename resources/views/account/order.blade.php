@use(App\Enums\OrderStatus)
<x-account-page :heading="__('site.order.heading', ['ref' => $order->reference()])">
    <p class="order-title">{{ $order->title }}</p>
    <dl class="facts">
        <div><dt>{{ __('site.order.status') }}</dt><dd><span class="status s-{{ $order->status->value }}">{{ $order->status->getLabel() }}</span></dd></div>
        <div><dt>{{ __('site.checkout.total') }}</dt><dd>{{ $order->amount() }}</dd></div>
        <div><dt>{{ __('site.order.date') }}</dt><dd>{{ App\Support\Digits::date($order->created_at) }}</dd></div>
        @if ($order->note)<div><dt>{{ __('site.order.note') }}</dt><dd>{{ $order->note }}</dd></div>@endif
    </dl>
    @if ($canPay && $gatewayReady)
        <form method="post" action="{{ route('payments.start', $order) }}">@csrf<button class="button">{{ __('site.order.pay', ['amount' => $order->amount()]) }}</button></form>
        <p class="muted">{{ __('site.order.pay_note') }}</p>
    @elseif ($canPay)
        <p class="flash">{{ __('site.order.gateway_off') }}</p>
    @elseif ($order->status === OrderStatus::Paid)
        <p class="flash">{{ __('site.order.paid') }}</p>
    @elseif ($order->status === OrderStatus::Reviewing)
        <p class="flash">{{ __('site.order.reviewing') }}</p>
    @endif
    @if ($order->payments->isNotEmpty())
        <h2>{{ __('site.order.payments') }}</h2>
        <ul class="orders">@foreach ($order->payments as $payment)<li><div><strong translate="no">{{ $payment->transaction_id }}</strong><span>{{ App\Support\Money::format($payment->amount_minor) }}</span><span>{{ $payment->status->getLabel() }}</span><span translate="no">{{ $payment->method }}</span></div></li>@endforeach</ul>
    @endif
</x-account-page>
