<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_home_page_directs_guests_to_registration(): void
    {
        $this->get('/')->assertRedirectToRoute('register');
    }
}
