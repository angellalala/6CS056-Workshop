<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_redirects_to_tasks(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/tasks');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/tasks');
        $response->assertRedirect(route('login'));
    }
}
