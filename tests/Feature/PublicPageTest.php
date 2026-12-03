<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    #[Test]
    public function public_marketplace_information_pages_are_available(): void
    {
        foreach (['terms', 'privacy', 'refund-policy', 'contact'] as $page) {
            $this->get('/'.$page)
                ->assertOk()
                ->assertInertia(fn ($response) => $response
                    ->component('InfoPage')
                    ->has('page.sections', 3));
        }
    }

    #[Test]
    public function unknown_information_page_is_not_exposed_by_the_catch_all_route(): void
    {
        $this->get('/not-a-content-page')->assertNotFound();
    }
}
