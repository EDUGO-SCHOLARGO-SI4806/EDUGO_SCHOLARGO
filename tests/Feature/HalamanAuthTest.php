<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_dan_register_punya_tombol_lihat_sandi(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee('Belum punya akun?')->assertDontSee('Penyelenggara baru?')
            ->assertSee('data-target="password"', false);

        $this->get(route('register'))->assertOk()
            ->assertSee('data-target="password"', false)
            ->assertSee('data-target="password_confirmation"', false);
    }
}
