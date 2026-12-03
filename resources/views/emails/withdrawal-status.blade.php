<x-mail::message>
# Withdrawal update

Hello {{ $withdrawal->vendor?->name }}, your withdrawal request of **₹{{ number_format((float) $withdrawal->amount, 2) }}** is now **{{ ucfirst($decision) }}**.

@if($withdrawal->admin_note)
Admin note: {{ $withdrawal->admin_note }}
@endif

@if($decision === 'paid')
The payout has been marked as transferred to your verified bank account.
@elseif($decision === 'rejected')
The reserved amount has been returned to your TexMela wallet.
@endif

Thanks,<br>TexMela team
</x-mail::message>
