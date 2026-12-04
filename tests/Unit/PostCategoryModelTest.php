<?php

namespace Tests\Unit;

use App\Models\PostCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostCategoryModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_category_has_expected_table_and_fillable_attributes(): void
    {
        $category = new PostCategory();

        $this->assertSame('posts_categories', $category->getTable());
        $this->assertSame(['title'], $category->getFillable());
    }

    public function test_post_category_can_be_created_with_a_title(): void
    {
        $category = PostCategory::factory()->create(['title' => 'Tutorials']);

        $this->assertDatabaseHas('posts_categories', [
            'id' => $category->id,
            'title' => 'Tutorials',
        ]);
    }
}
