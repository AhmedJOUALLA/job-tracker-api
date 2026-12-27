<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
  use RefreshDatabase;

  public function test_guest_cannot_list_applications(): void
  {
      $response = $this->getJson('/api/applications');

      $response->assertStatus(401);
  }
}
