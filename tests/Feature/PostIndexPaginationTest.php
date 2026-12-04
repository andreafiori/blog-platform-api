<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('index returns paginated posts with default page size', function () {
    $user = User::factory()->create();
    Post::factory()->count(20)->create();

    $response = $this->actingAs($user, 'sanctum')
        ->getJson('/posts');

    $response->assertOk()
        ->assertJsonCount(15, 'data')
        ->assertJsonStructure(['links', 'meta']);

    expect($response->json('meta.per_page'))->toBe(15)
        ->and($response->json('meta.total'))->toBe(20);
});

test('index respects the per_page query parameter', function () {
    $user = User::factory()->create();
    Post::factory()->count(20)->create();

    $response = $this->actingAs($user, 'sanctum')
        ->getJson('/posts?per_page=5');

    $response->assertOk()
        ->assertJsonCount(5, 'data');

    expect($response->json('meta.per_page'))->toBe(5)
        ->and($response->json('meta.current_page'))->toBe(1);
});

test('index caps per_page at 100', function () {
    $user = User::factory()->create();
    Post::factory()->count(2)->create();

    $response = $this->actingAs($user, 'sanctum')
        ->getJson('/posts?per_page=500');

    $response->assertOk();

    expect($response->json('meta.per_page'))->toBe(100);
});

test('index returns the second page when requested', function () {
    $user = User::factory()->create();
    Post::factory()->count(20)->create();

    $response = $this->actingAs($user, 'sanctum')
        ->getJson('/posts?per_page=15&page=2');

    $response->assertOk()
        ->assertJsonCount(5, 'data');

    expect($response->json('meta.current_page'))->toBe(2)
        ->and($response->json('meta.total'))->toBe(20);
});
