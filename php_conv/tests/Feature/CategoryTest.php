<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('categories.store'), [
            'name' => 'أجهزة',
            'description' => 'وصف التصنيف',
        ])->assertRedirect(route('categories.index'));

        $category = Category::firstOrFail();
        $this->assertSame('أجهزة', $category->name);

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('أجهزة');

        $this->get(route('categories.edit', $category))
            ->assertOk()
            ->assertSee('Update Category')
            ->assertSee('value="أجهزة"', false);

        $this->put(route('categories.update', $category), [
            'name' => 'أجهزة منزلية',
            'description' => '',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'أجهزة منزلية',
        ]);

        $this->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_name_is_required(): void
    {
        $this->from(route('categories.index'))
            ->post(route('categories.store'), ['name' => '', 'description' => ''])
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 0);
    }
}
