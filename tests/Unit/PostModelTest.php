<?php

namespace Tests\Unit;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_has_expected_table_and_fillable_attributes(): void
    {
        $post = new Post();

        $this->assertSame('posts', $post->getTable());
        $this->assertSame(['title', 'content', 'category_id'], $post->getFillable());
    }

    public function test_post_belongs_to_a_category(): void
    {
        $category = PostCategory::factory()->create();
        $post = Post::factory()->create([
            'category_id' => $category->id,
        ]);

        $this->assertInstanceOf(PostCategory::class, $post->category);
        $this->assertTrue($post->category->is($category));
    }

    public function test_post_belongs_to_many_tags(): void
    {
        $post = Post::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $post->tags()->attach($tags->pluck('id'));
        $post->refresh();

        $this->assertCount(2, $post->tags);
        $this->assertTrue($post->tags->contains($tags->first()));
        $this->assertTrue($post->tags->contains($tags->last()));
    }
}