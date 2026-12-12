<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Root redirects to the default active locale homepage.
     */
    public function test_the_application_redirects_to_default_locale_and_renders_home(): void
    {
        Storage::fake('public');
        $this->seed();

        $response = $this->get('/');
        $response->assertRedirect('/en');

        $home = $this->get('/en');
        $home->assertStatus(200);
    }
}
