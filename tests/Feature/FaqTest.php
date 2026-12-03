<?php

namespace Tests\Feature;

use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_faq_page_shows_active_faqs_in_display_order(): void
    {
        Faq::factory()->create(['question' => 'Second question?', 'sort_order' => 2, 'is_active' => true]);
        Faq::factory()->create(['question' => 'Hidden question?', 'sort_order' => 1, 'is_active' => false]);
        Faq::factory()->create(['question' => 'First question?', 'sort_order' => 1, 'is_active' => true]);

        $response = $this->get('/faq');

        $response->assertOk()->assertInertia(fn ($page) => $page
            ->component('Faq')
            ->where('faqs.0.question', 'First question?')
            ->where('faqs.1.question', 'Second question?')
            ->missing('faqs.2'));
    }
}
