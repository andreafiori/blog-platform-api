<?php

namespace Tests\Unit;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_tag_has_expected_table_and_fillable_attributes(): void
    {
        $tag = new Tag();

        $this->assertSame('tags', $tag->getTable());
        $this->assertSame(['title'], $tag->getFillable());
    }

    public function test_tag_can_be_created_with_a_title(): void
    {
        $tag = Tag::factory()->create(['title' => 'Laravel']);

        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'title' => 'Laravel',
        ]);
    }
}
