<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_login_page_loads_successfully(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
    }
}