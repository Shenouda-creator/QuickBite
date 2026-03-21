<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test successful registration flow.
     */
    public function test_user_can_register_and_verify_otp()
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '1001234567',
            'country_code' => '+20',
        ]);

        $response->assertRedirect(route('otp.verify'));
        $registrationData = session('registration_data');
        $this->assertNotNull($registrationData);
        
        $otp = $registrationData['otp_code'];
        
        $response = $this->post(route('otp.verify.post'), [
            'otp' => (string)$otp,
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated('web');
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'Test User',
        ]);
    }

    /**
     * Test validation during registration.
     */
    public function test_registration_requires_valid_data()
    {
        $response = $this->post(route('register.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
            'phone' => 'abc',
            'country_code' => '20', // missing +
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'phone', 'country_code']);
    }

    /**
     * Test successful login.
     */
    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $response = $this->post(route('login.authenticate'), [
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test login validation.
     */
    public function test_login_requires_existing_email()
    {
        $response = $this->post(route('login.authenticate'), [
            'email' => 'nonexistent@example.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }
}
