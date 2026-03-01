<?php

namespace Tests\Feature\Api;

use App\Models\Activity;
use App\Models\Community;
use App\Models\Gallery;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CommunityContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_communities()
    {
        Community::create([
            'name' => 'Test Community',
            'description' => 'Description',
            'category' => 'Test',
            'contact' => '12345',
            'image' => 'test.jpg'
        ]);

        $response = $this->getJson('/api/v1/communities');

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Test Community']);
    }

    public function test_can_show_community_with_content()
    {
        $community = Community::create([
            'name' => 'Test Community',
            'description' => 'Description',
            'category' => 'Test',
            'contact' => '12345',
            'image' => 'test.jpg'
        ]);

        News::create([
            'community_id' => $community->id,
            'title' => 'Test News',
            'slug' => 'test-news',
            'content' => 'Content',
            'excerpt' => 'Excerpt',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Gallery::create([
            'community_id' => $community->id,
            'title' => 'Test Gallery',
            'image' => 'gallery.jpg',
        ]);

        Activity::create([
            'community_id' => $community->id,
            'title' => 'Test Activity',
            'description' => 'Description',
            'date' => now(),
            'location' => 'Location',
        ]);

        // Test by ID
        $response = $this->getJson('/api/v1/communities/' . $community->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Test Community')
            ->assertJsonPath('data.news.0.title', 'Test News')
            ->assertJsonPath('data.galleries.0.title', 'Test Gallery')
            ->assertJsonPath('data.activities.0.title', 'Test Activity');
    }


    public function test_returns_404_for_invalid_community()
    {
        $response = $this->getJson('/api/v1/communities/999');
        $response->assertStatus(404);
    }
}
