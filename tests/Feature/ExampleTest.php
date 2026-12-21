<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_renders_landing_page_with_login_access(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('CoreLedger');
        $response->assertSee('Home');
        $response->assertSee('Smart Accounting &amp; Payroll for', false);
        $response->assertSee(route('login'), false);
        $response->assertSee(route('register'), false);
    }
}
