<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustedProxyHttpsTest extends TestCase
{
    public function test_forwarded_https_is_used_for_generated_form_actions(): void
    {
        $response = $this->get('http://localhost/login', [
            'X-Forwarded-Proto' => 'https',
        ]);

        $response->assertOk();
        $response->assertSee('action="https://localhost/login"', false);
    }
}
