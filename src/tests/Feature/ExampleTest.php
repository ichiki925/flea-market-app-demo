<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{

    public function test_example()
    {
        $response = $this->get('/some-endpoint');
        $response->assertStatus(200);
    }
}
