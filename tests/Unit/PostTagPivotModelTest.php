<?php

namespace Tests\Unit;

use App\Models\Post;
use App\Models\PostTagPivot;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTagPivotModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_tag_pivot_has_expected_table_and_fillable_attributes(): void
    {
        $pivot = new PostTagPivot();

        $this->assertSame('posts_tags_pivot', $pivot->getTable());
        $this->assertSame(['blog_id', 'tag_id'], $pivot->getFillable());
    }

    public function test_post_tag_pivot_rows_are_created_when_attaching_tags(): void
    {
        $post = Post::factory()->create();
        $tag = Tag::factory()->create();

        $post->tags()->attach($tag->id);

        $this->assertDatabaseHas('posts_tags_pivot', [
            'post_id' => $post->id,
            'tag_id' => $tag->id,
        ]);
    }
}
