<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_profile(): void
    {
        $this->get(route('profile.show'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_open_profile_from_the_navbar(): void
    {
        $user = User::where('username', 'dimas.sarpras')->firstOrFail();

        $this->actingAs($user)->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Profil saya')
            ->assertSee('Nama lengkap')
            ->assertSee('Informasi akun');
    }

    public function test_user_can_update_profile_without_changing_account_access(): void
    {
        $user = User::where('username', 'dimas.sarpras')->firstOrFail();

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Dimas Pratama Baru',
            'username' => $user->username,
            'email' => $user->email,
            'phone' => '081234567890',
            'kelas' => 'XII-1',
            'role' => 'admin_sistem',
            'is_active' => false,
        ]);

        $response->assertRedirect(route('profile.show'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Dimas Pratama Baru',
            'username' => $user->username,
            'email' => $user->email,
            'phone' => '081234567890',
            'role' => 'admin_sarpras',
            'is_active' => true,
        ]);
    }

    public function test_student_must_provide_a_class_when_updating_profile(): void
    {
        $student = User::where('username', 'fajar.xi2')->firstOrFail();

        $response = $this->actingAs($student)
            ->from(route('profile.show'))
            ->put(route('profile.update'), [
                'name' => $student->name,
                'username' => $student->username,
                'email' => $student->email,
                'kelas' => '',
            ]);

        $response->assertRedirect(route('profile.show'))
            ->assertSessionHasErrors(['kelas']);
        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'kelas' => 'XI-2',
        ]);
    }
}
