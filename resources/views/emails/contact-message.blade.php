<x-mail::message>
# New contact message

You have received a new message from the TexMela contact form.

**Name:** {{ $contactMessage->name }}  
**Phone:** {{ $contactMessage->phone }}  
**Email:** {{ $contactMessage->email ?: 'Not provided' }}  
**Received:** {{ $contactMessage->created_at?->format('d M Y, h:i A') }}

**Message:**

{{ $contactMessage->message ?: 'No message provided.' }}

You can review this contact message from the admin panel.

Thanks,  
{{ config('app.name') }}
</x-mail::message>
