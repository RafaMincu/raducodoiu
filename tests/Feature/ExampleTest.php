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

        $response
            ->assertStatus(200)
            ->assertSee('<html lang="ro">', false)
            ->assertSee('<title>Antrenor personal la 18GYM, Cluj-Napoca | Radu Codoiu</title>', false)
            ->assertSee('<link rel="canonical" href="https://raducodoiu.ro/">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('type="application/ld+json"', false);

        $matchCount = preg_match(
            '/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s',
            $response->getContent(),
            $matches
        );

        $this->assertSame(1, $matchCount);

        $structuredData = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('https://schema.org', $structuredData['@context']);
        $this->assertSame('Radu Codoiu', $structuredData['@graph'][2]['name']);
    }
}
