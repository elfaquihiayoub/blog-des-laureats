<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_somme_calculation(): void
    {
        $response = $this->get('/somme/3/5');

        $response->assertStatus(200);
        $response->assertSeeText('3 + 5 = 8');
    }
}
