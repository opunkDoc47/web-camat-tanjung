<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Blog;
use App\Models\Category;

class BlogTest extends TestCase
{
    use RefreshDatabase;
    
    /**
     * Test that the blog index page loads correctly.
     */
    public function test_blog_index_page_loads(): void
    {
        $response = $this->get(route('frontend.blog.index'));
        $response->assertStatus(200);
    }
    
    /**
     * Test that a blog post can be viewed.
     */
    public function test_blog_post_can_be_viewed(): void
    {
        $category = Category::factory()->create();
        $blog = Blog::factory()->create([
            'category_id' => $category->id,
            'status' => true,
        ]);
        
        $response = $this->get(route('frontend.blog.show', $blog->slug));
        $response->assertStatus(200);
        $response->assertSee($blog->title);
    }
    
    /**
     * Test that a blog post can be created with status checked.
     */
    public function test_blog_can_be_created_with_status_checked(): void
    {
        $category = Category::factory()->create();
        
        $response = $this->post(route('admin.blog.store'), [
            'title' => 'Test Blog Post',
            'category_id' => $category->id,
            'type' => 'Berita',
            'excerpt' => 'This is a test excerpt',
            'body' => 'This is the full content of the blog post',
            'status' => '1', // Checked
        ]);
        
        $response->assertRedirect(route('admin.blog.index'));
        $this->assertDatabaseHas('blogs', ['title' => 'Test Blog Post', 'status' => true]);
        
        // Check that published_at was set
        $blog = Blog::where('title', 'Test Blog Post')->first();
        $this->assertNotNull($blog->published_at);
    }
    
    /**
     * Test that a blog post can be created with status unchecked.
     */
    public function test_blog_can_be_created_with_status_unchecked(): void
    {
        $category = Category::factory()->create();
        
        $response = $this->post(route('admin.blog.store'), [
            'title' => 'Draft Blog Post',
            'category_id' => $category->id,
            'type' => 'Berita',
            'excerpt' => 'This is a draft excerpt',
            'body' => 'This is the full content of the draft blog post',
            // status is not sent, which means unchecked
        ]);
        
        $response->assertRedirect(route('admin.blog.index'));
        $this->assertDatabaseHas('blogs', ['title' => 'Draft Blog Post', 'status' => false]);
        
        // Check that published_at was not set
        $blog = Blog::where('title', 'Draft Blog Post')->first();
        $this->assertNull($blog->published_at);
    }
    
    /**
     * Test that a blog post can be updated with status checked.
     */
    public function test_blog_can_be_updated_with_status_checked(): void
    {
        $category = Category::factory()->create();
        $blog = Blog::factory()->create([
            'category_id' => $category->id,
            'status' => false,
            'published_at' => null,
        ]);
        
        $response = $this->put(route('admin.blog.update', $blog), [
            'title' => $blog->title,
            'category_id' => $category->id,
            'type' => $blog->type,
            'excerpt' => $blog->excerpt,
            'body' => $blog->body,
            'status' => '1', // Checked
        ]);
        
        $response->assertRedirect(route('admin.blog.index'));
        $blog->refresh();
        $this->assertTrue($blog->status);
        $this->assertNotNull($blog->published_at);
    }
    
    /**
     * Test that a blog post can be updated with status unchecked.
     */
    public function test_blog_can_be_updated_with_status_unchecked(): void
    {
        $category = Category::factory()->create();
        $blog = Blog::factory()->create([
            'category_id' => $category->id,
            'status' => true,
            'published_at' => now(),
        ]);
        
        $response = $this->put(route('admin.blog.update', $blog), [
            'title' => $blog->title,
            'category_id' => $category->id,
            'type' => $blog->type,
            'excerpt' => $blog->excerpt,
            'body' => $blog->body,
            // status is not sent, which means unchecked
        ]);
        
        $response->assertRedirect(route('admin.blog.index'));
        $blog->refresh();
        $this->assertFalse($blog->status);
        $this->assertNull($blog->published_at);
    }
}