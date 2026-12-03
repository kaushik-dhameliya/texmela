<x-mail::message>
# Design review update
Your design **{{ $design->title }}** was marked **{{ str_replace('_',' ', $decision) }}**.
@if($design->review_note)
**Admin note:** {{ $design->review_note }}
@endif
<x-mail::button :url="url('/dashboard')">Open your dashboard</x-mail::button>
Thanks,<br>{{ config('app.name') }}
</x-mail::message>
