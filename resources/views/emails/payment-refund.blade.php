<x-mail::message>
# Payment refunded

Your payment for order **{{ $payment->order?->order_number }}** has been refunded.

**Amount:** ₹{{ number_format((float) $payment->amount, 2) }}

**Reason:** {{ $reason }}

The refund has been recorded in your TexMela payment history. Your payment provider may take additional time to reflect the amount in your account.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
