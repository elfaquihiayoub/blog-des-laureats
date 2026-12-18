<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeServiceTest extends TestCase
{
    public function test_somme_with_service(): void
    {
        $response = $this->get('/somme-service/3/5');

        $response->assertStatus(200);
        $response->assertSeeText('3 + 5 = 8');
    }
}
