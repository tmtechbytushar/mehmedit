<x-account-page :heading="__('site.account.heading')">
    @if ($orders->isEmpty())
        <p class="muted">{{ __('site.account.empty') }}</p>
        <a class="button" href="{{ lroute('services.index') }}">{{ __('site.account.browse') }}</a>
    @else
        <ul class="orders">
            @foreach ($orders as $order)
                <li><a href="{{ route('orders.show', $order) }}"><strong>{{ $order->title }}</strong><span>{{ $order->amount() }}</span><span class="status s-{{ $order->status->value }}">{{ $order->status->getLabel() }}</span><time datetime="{{ $order->created_at->toDateString() }}">{{ App\Support\Digits::date($order->created_at) }}</time></a></li>
            @endforeach
        </ul>
        {{ $orders->links('partials.pagination') }}
    @endif
</x-account-page>
