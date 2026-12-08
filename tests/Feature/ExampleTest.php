<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_unknown_page_renders_the_theme_error_page(): void
    {
        $this->get('/not-a-kubu-tropis-page')
            ->assertNotFound()
            ->assertSee('Page Not Found');
    }

    public function test_booking_javascript_uses_the_registered_booking_route(): void
    {
        $this->get('/assets/gp_be_config.js')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/javascript')
            ->assertSee('guestpro_bkengine_global')
            ->assertSee('/booking', false);
    }
}
