<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('img/genshin.jpg');
    }

    public function test_guest_can_view_home_and_catalog_links(): void
    {
        $this->get('/home')
            ->assertOk()
            ->assertSee('Jelajahi Karakter')
            ->assertSee(route('characters.index'))
            ->assertSee(route('weapons.index'))
            ->assertSee(route('artefacts.index'))
            ->assertSee(route('topups.create'))
            ->assertSee(route('jokis.create'));
    }
}
