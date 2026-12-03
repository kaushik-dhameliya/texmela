<x-mail::message>
# KYC verification update

Hello {{ $document->vendor?->name }}, your KYC document (**{{ $document->document_type }}**) was **{{ ucfirst($decision) }}** by the TexMela admin team.

@if($document->review_note)
Review note: {{ $document->review_note }}
@endif

@if($decision === 'approved')
Your vendor payout profile is now eligible for withdrawal requests.
@else
Please update your document/profile details and submit again.
@endif

Thanks,<br>TexMela team
</x-mail::message>
