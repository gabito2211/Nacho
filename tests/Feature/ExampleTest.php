<?php

namespace Tests\Feature;

use App\Models\ArtistProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        ArtistProfile::query()->create([
            'first_name' => 'Test', 'last_name' => 'Artist', 'alias' => 'TA',
        ]);
        $response = $this->get('/');
        $response->assertStatus(200);
    }
}
