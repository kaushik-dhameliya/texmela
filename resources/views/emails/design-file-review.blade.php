<x-mail::message>
# Design file review update
Your **{{ $file->original_name }}** ({{ $file->format }}) file for **{{ $file->design->title }}** was marked **{{ $decision }}**.
@if($file->review_note)
**Admin note:** {{ $file->review_note }}
@endif
<x-mail::button :url="url('/vendor/designs/'.$file->design->slug.'/edit')">Open your design</x-mail::button>
Thanks,<br>{{ config('app.name') }}
</x-mail::message>