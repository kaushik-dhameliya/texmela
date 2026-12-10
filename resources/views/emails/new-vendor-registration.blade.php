<x-mail::message>
# New vendor registration

A new vendor has registered and is waiting for admin review.

**Vendor:** {{ $profile->user?->name }}  
**Store:** {{ $profile->store_name }}  
**Email:** {{ $profile->user?->email }}  
**Registered:** {{ $profile->created_at?->format('d M Y, h:i A') }}

<x-mail::button :url="url('/admin/vendor-profiles')">Review vendor profile</x-mail::button>

Thanks,<br>{{ config('app.name') }}
</x-mail::message>
