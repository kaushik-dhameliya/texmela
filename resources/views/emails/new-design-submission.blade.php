<x-mail::message>
# {{ $resubmission ? 'Design resubmitted for review' : 'New design submitted for review' }}

{{ $design->vendor?->name }} uploaded **{{ $design->title }}** and it is ready for admin review.

**Design code:** {{ $design->design_code }}  
**Category:** {{ $design->category?->name }}  
**Price:** ₹{{ number_format((float) $design->price, 2) }}  
**Status:** {{ str_replace('_', ' ', $design->status) }}

<x-mail::button :url="url('/admin/designs')">Review design</x-mail::button>

Thanks,<br>{{ config('app.name') }}
</x-mail::message>
