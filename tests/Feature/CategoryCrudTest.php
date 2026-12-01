<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_can_be_created_read_updated_and_deleted(): void
    {
        $this->get(route('categories.index'))
            ->assertOk();

        $this->get(route('categories.create'))
            ->assertOk();

        $this->post(route('categories.store'), [
            'name' => 'Electricite',
            'description' => 'Travaux electriques',
        ])->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Electricite')->firstOrFail();

        $this->get(route('categories.show', $category))
            ->assertOk()
            ->assertSee('Electricite');

        $this->put(route('categories.update', $category), [
            'name' => 'Plomberie',
            'description' => 'Travaux de plomberie',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Plomberie',
        ]);

        $this->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertModelMissing($category);
    }

    public function test_category_name_is_required(): void
    {
        $this->from(route('categories.create'))
            ->post(route('categories.store'), [
                'name' => '',
                'description' => 'Description',
            ])
            ->assertRedirect(route('categories.create'))
            ->assertSessionHasErrors('name');
    }
}
