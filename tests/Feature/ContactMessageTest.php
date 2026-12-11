<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_saves_required_and_optional_details(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Aari Studio',
            'phone' => '9876543210',
            'email' => 'hello@example.com',
            'message' => 'I need help with a design download.',
        ]);

        $response->assertRedirect('/contact');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Aari Studio',
            'phone' => '9876543210',
            'email' => 'hello@example.com',
            'message' => 'I need help with a design download.',
        ]);
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_contact_form_sends_notification_to_the_configured_admin_email(): void
    {
        Mail::fake();
        config(['mail.admin_address' => 'admin@example.com']);

        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Aari Studio',
            'phone' => '9876543210',
            'email' => 'hello@example.com',
            'message' => 'Please help with my order.',
        ]);

        $response->assertRedirect('/contact');
        $contactMessage = ContactMessage::firstOrFail();

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail) use ($contactMessage): bool {
            return $mail->hasTo('admin@example.com')
                && $mail->hasReplyTo('hello@example.com')
                && $mail->contactMessage->is($contactMessage);
        });
    }

    public function test_contact_form_requires_name_and_phone(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'email' => 'hello@example.com',
            'message' => 'Missing required contact details.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHasErrors(['name', 'phone']);
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
