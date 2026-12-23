<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dan_penyelenggara_bisa_keluar_dari_portal(): void
    {
        foreach ([
            [User::ROLE_ADMIN, 'admin.accounts.index'],
            [User::ROLE_ORGANIZER, 'admin.scholarships.index'],
        ] as [$role, $halaman]) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $html = $this->get(route($halaman))->assertOk()->getContent();

            // Satu di sidebar (layar lebar) dan satu di bilah atas (layar kecil).
            $this->assertSame(2, substr_count($html, 'action="'.route('logout').'"'));

            $this->post(route('logout'))->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }
}
