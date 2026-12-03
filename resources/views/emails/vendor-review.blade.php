<x-mail::message>
# Vendor profile review

Hello {{ $profile->user?->name }}, your studio profile **{{ $profile->store_name }}** was marked **{{ ucfirst($decision) }}** by the TexMela admin team.

@if($profile->review_note)
Admin note: {{ $profile->review_note }}
@endif

@if($decision === 'approved')
Your studio can now publish designs and receive marketplace earnings after each approved sale.
@else
Please update your studio or verification details and submit them again.
@endif

<x-mail::button :url="url('/dashboard')">Open your dashboard</x-mail::button>
Thanks,<br>{{ config('app.name') }}
</x-mail::message>
