<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Blog;
use App\Models\Category;

class FrontendBlogTest extends TestCase
{
    /**
     * Test that the blog show page loads correctly.
     */
    public function test_blog_show_page_loads(): void
    {
        // Create a category
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category'
        ]);
        
        // Create a blog post
        $blog = Blog::create([
            'title' => 'Test Blog Post',
            'category_id' => $category->id,
            'type' => 'Berita',
            'slug' => 'test-blog-post',
            'excerpt' => 'This is a test excerpt',
            'body' => 'This is the full content of the blog post',
            'status' => true,
        ]);
        
        $response = $this->get(route('frontend.blog.show', $blog->slug));
        $response->assertStatus(200);
        $response->assertSee($blog->title);
    }
}