<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register and must verify otp', function () {
    // Mock Captcha
    // In a real app, you might use a testing facade or config to key bypass
    // For now, simpler to assume we can validation bypass or just valid data if we could know the hash.
    // However, since we cannot easily predict captcha, we will rely on integration testing 
    // OR we change the controller validation to be nullable in 'testing' env.
    // A robust way:
    $this->app['validator']->extend('captcha', function () {
        return true;
    });

    $response = $this->post('/register', [
        'full_name' => 'Test User',
        'username' => 'testuser',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'education_level' => 'Bachelor',
        'phone_number' => '07701234567',
        'age_group' => '20-29',
        'captcha' => '1234', // Mocked to pass
    ]);

    // Should NOT be authenticated yet
    $this->assertGuest();
    
    // Should pass validation and redirect to otp verify
    $response->assertRedirect(route('otp.verify'));
    $response->assertSessionHas('success');
    
    // Check DB for user
    $user = \App\Models\User::where('email', 'test@example.com')->first();
    $this->assertNotNull($user);
    $this->assertEquals('pending', $user->status);
    $this->assertNotNull($user->otp_code);

    // Now Verify OTP
    $responseOtp = $this->withSession(['auth_otp_user_id' => $user->id])
                        ->post('/verify-otp', [
                            'otp' => $user->otp_code,
                        ]);
    
    $responseOtp->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
    
    $user->refresh();
    $this->assertNull($user->otp_code);
    $this->assertEquals('active', $user->status);
});
