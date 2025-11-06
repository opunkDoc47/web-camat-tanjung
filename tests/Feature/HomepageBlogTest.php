<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Str;

class HomepageBlogTest extends TestCase
{
    /**
     * Test that the homepage loads correctly with blog section.
     */
    public function test_homepage_loads_with_blog_section()
    {
        // Create a category
        $category = Category::firstOrCreate([
            'slug' => 'test-category-' . Str::random(5)
        ], [
            'name' => 'Test Category',
        ]);
        
        // Create a blog post
        $blog = Blog::firstOrCreate([
            'slug' => 'test-blog-post-' . Str::random(5)
        ], [
            'title' => 'Test Blog Post',
            'category_id' => $category->id,
            'type' => 'Berita',
            'excerpt' => 'This is a test excerpt',
            'body' => 'This is the full content of the blog post',
            'status' => true,
        ]);
        
        $response = $this->get(route('frontend.home'));
        $response->assertStatus(200);
        $response->assertSee('Berita & Pengumuman Terbaru');
        $response->assertSee($blog->title);
    }
}