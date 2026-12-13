<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_buku_index_requires_authentication(): void
    {
        $response = $this->get('/buku');

        $response->assertRedirect('/login');
    }
}