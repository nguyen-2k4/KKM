<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiGeneralTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test requesting an invalid action on api route
     */
    public function test_api_invalid_action(): void
    {
        $response = $this->get('/api?action=invalid_action_name');

        $response->assertStatus(400);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Action không hợp lệ',
        ]);
    }
}
