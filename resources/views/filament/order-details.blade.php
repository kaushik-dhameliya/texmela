@php
    $payment = $selectedPayment ?? $order?->payments?->sortByDesc('id')->first();
    $payload = is_array($payment?->payload) ? $payment->payload : [];
    $event = data_get($payload, 'event') ?: ($payment?->status ?? $order?->status ?? 'unknown');
    $reason = data_get($payload, 'error.description')
        ?: data_get($payload, 'error.reason')
        ?: data_get($payload, 'message')
        ?: data_get($payload, 'gateway_status');
@endphp

@if (! $order)
    <div class="rounded-xl border border-danger-300 bg-danger-50 p-5 text-sm text-danger-700">
        This payment is not linked to an order.
    </div>
@else
    <div class="space-y-6 text-sm">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
                <div class="text-xs text-gray-500">Order</div>
                <div class="mt-1 font-semibold">{{ $order->order_number }}</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
                <div class="text-xs text-gray-500">Buyer</div>
                <div class="mt-1 font-semibold">{{ $order->buyer?->name ?? '—' }}</div>
                <div class="text-xs text-gray-500">{{ $order->buyer?->email ?? '' }}</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
                <div class="text-xs text-gray-500">Order status</div>
                <div class="mt-1 font-semibold">{{ ucfirst($order->status) }}</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
                <div class="text-xs text-gray-500">Total</div>
                <div class="mt-1 font-semibold">₹{{ number_format((float) $order->total, 2) }}</div>
            </div>
        </div>

        <div>
            <h3 class="mb-3 text-base font-semibold">Products in checkout</h3>
            <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-white/10">
                @forelse ($order->items as $item)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 p-4 last:border-0 dark:border-white/10">
                        <div>
                            <div class="font-semibold">{{ $item->design?->title ?? 'Deleted design' }}</div>
                            <div class="text-xs text-gray-500">Vendor: {{ $item->vendor?->name ?? '—' }}</div>
                        </div>
                        <div class="text-right text-xs text-gray-500">
                            <div>Price: <span class="font-semibold text-gray-900 dark:text-white">₹{{ number_format((float) $item->price, 2) }}</span></div>
                            <div>Commission ₹{{ number_format((float) $item->commission_amount, 2) }} · Vendor ₹{{ number_format((float) $item->vendor_amount, 2) }}</div>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-gray-500">No checkout items found.</div>
                @endforelse
            </div>
        </div>

        @if ($payment)
            <div>
                <h3 class="mb-3 text-base font-semibold">Payment attempt</h3>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                        <div class="text-xs text-gray-500">Payment status</div>
                        <div class="mt-1 font-semibold">{{ ucfirst($payment->status) }}</div>
                        <div class="mt-1 text-xs text-gray-500">{{ $payment->created_at?->format('d M Y, h:i A') }}</div>
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                        <div class="text-xs text-gray-500">Attempt / result</div>
                        <div class="mt-1 break-words font-semibold">{{ $event }}</div>
                        @if ($reason)
                            <div class="mt-1 text-xs text-danger-600">{{ $reason }}</div>
                        @endif
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                        <div class="text-xs text-gray-500">Razorpay order ID</div>
                        <div class="mt-1 break-all font-mono text-xs">{{ $payment->gateway_order_id ?: $order->razorpay_order_id ?: '—' }}</div>
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                        <div class="text-xs text-gray-500">Razorpay payment ID</div>
                        <div class="mt-1 break-all font-mono text-xs">{{ $payment->gateway_payment_id ?: $order->razorpay_payment_id ?: '—' }}</div>
                    </div>
                </div>
            </div>

            @if ($payload)
                <details class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <summary class="cursor-pointer font-semibold">Gateway payload</summary>
                    <pre class="mt-3 max-h-72 overflow-auto whitespace-pre-wrap break-words rounded-lg bg-gray-950 p-3 text-xs text-gray-200">{{ json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                </details>
            @endif
        @endif
    </div>
@endif