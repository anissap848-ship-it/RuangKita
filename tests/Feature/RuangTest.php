<?php

namespace Tests\Feature;

use Tests\TestCase;

class RuangTest extends TestCase
{
    public function test_daftar_ruang_dapat_diakses(): void
    {
        $response = $this->getJson('/api/ruangs');

        $response->assertStatus(200);
    }
}
