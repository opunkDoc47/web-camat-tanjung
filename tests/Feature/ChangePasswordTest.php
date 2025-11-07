<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ChangePasswordTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test user
        $this->user = User::factory()->create([
            'password' => Hash::make('current_password')
        ]);
    }

    /** @test */
    public function user_can_view_change_password_form()
    {
        $response = $this->actingAs($this->user)
                         ->get(route('admin.change-password'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.change-password');
    }

    /** @test */
    public function user_can_change_their_password_via_regular_post()
    {
        $response = $this->actingAs($this->user)
                         ->post(route('admin.change-password.post'), [
                             'current_password' => 'current_password',
                             'new_password' => 'new_password123',
                             'new_password_confirmation' => 'new_password123',
                         ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Password berhasil diubah.');
        
        // Verify the password was actually changed
        $this->assertTrue(Hash::check('new_password123', $this->user->fresh()->password));
    }

    /** @test */
    public function user_can_change_their_password_via_ajax()
    {
        $response = $this->actingAs($this->user)
                         ->post(route('admin.change-password.post'), [
                             'current_password' => 'current_password',
                             'new_password' => 'new_password123',
                             'new_password_confirmation' => 'new_password123',
                         ], [
                             'X-Requested-With' => 'XMLHttpRequest'
                         ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Password berhasil diubah.'
        ]);
        
        // Verify the password was actually changed
        $this->assertTrue(Hash::check('new_password123', $this->user->fresh()->password));
    }

    /** @test */
    public function user_cannot_change_password_with_incorrect_current_password()
    {
        $response = $this->actingAs($this->user)
                         ->post(route('admin.change-password.post'), [
                             'current_password' => 'wrong_password',
                             'new_password' => 'new_password123',
                             'new_password_confirmation' => 'new_password123',
                         ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        
        // Verify the password was not changed
        $this->assertTrue(Hash::check('current_password', $this->user->fresh()->password));
    }

    /** @test */
    public function user_cannot_change_password_with_incorrect_current_password_via_ajax()
    {
        $response = $this->actingAs($this->user)
                         ->post(route('admin.change-password.post'), [
                             'current_password' => 'wrong_password',
                             'new_password' => 'new_password123',
                             'new_password_confirmation' => 'new_password123',
                         ], [
                             'X-Requested-With' => 'XMLHttpRequest'
                         ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => false,
            'message' => 'Password saat ini tidak sesuai.',
            'errors' => [
                'current_password' => ['Password saat ini tidak sesuai.']
            ]
        ]);
        
        // Verify the password was not changed
        $this->assertTrue(Hash::check('current_password', $this->user->fresh()->password));
    }

    /** @test */
    public function user_cannot_change_password_when_new_passwords_do_not_match()
    {
        $response = $this->actingAs($this->user)
                         ->post(route('admin.change-password.post'), [
                             'current_password' => 'current_password',
                             'new_password' => 'new_password123',
                             'new_password_confirmation' => 'different_password',
                         ]);

        $response->assertSessionHasErrors(['new_password']);
        
        // Verify the password was not changed
        $this->assertTrue(Hash::check('current_password', $this->user->fresh()->password));
    }

    /** @test */
    public function user_cannot_change_password_when_new_password_is_too_short()
    {
        $response = $this->actingAs($this->user)
                         ->post(route('admin.change-password.post'), [
                             'current_password' => 'current_password',
                             'new_password' => 'short',
                             'new_password_confirmation' => 'short',
                         ]);

        $response->assertSessionHasErrors(['new_password']);
        
        // Verify the password was not changed
        $this->assertTrue(Hash::check('current_password', $this->user->fresh()->password));
    }
}