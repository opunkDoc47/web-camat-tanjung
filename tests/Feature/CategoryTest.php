<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Category;

class CategoryTest extends TestCase
{
    use RefreshDatabase;
    
    /**
     * Test that the category index page loads correctly.
     */
    public function test_category_index_page_loads(): void
    {
        $response = $this->get(route('admin.category.index'));
        $response->assertStatus(200);
    }
    
    /**
     * Test that a category can be created.
     */
    public function test_category_can_be_created(): void
    {
        $response = $this->post(route('admin.category.store'), [
            'name' => 'Test Category',
        ]);
        
        $response->assertRedirect(route('admin.category.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Test Category']);
    }
    
    /**
     * Test that a category can be updated.
     */
    public function test_category_can_be_updated(): void
    {
        $category = Category::factory()->create();
        
        $response = $this->put(route('admin.category.update', $category), [
            'name' => 'Updated Category',
        ]);
        
        $response->assertRedirect(route('admin.category.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Updated Category']);
    }
}
