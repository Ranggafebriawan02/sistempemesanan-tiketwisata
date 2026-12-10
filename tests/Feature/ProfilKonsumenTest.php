<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilKonsumenTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function konsumen(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'level' => User::ROLE_KONSUMEN,
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Nama Baru Konsumen',
            'email' => 'nama.baru@pumastarjaya.test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Baru No. 1, Kota Metro',
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('konsumen.profil.edit'))->assertRedirect(route('login'));
        $this->put(route('konsumen.profil.update'), $this->payload())->assertRedirect(route('login'));
    }

    public function test_non_konsumen_cannot_access_profile_page(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_BENDAHARA, User::ROLE_DIREKTUR] as $level) {
            $user = User::factory()->create(['level' => $level]);

            $this->actingAs($user)
                ->get(route('konsumen.profil.edit'))
                ->assertForbidden();

            $this->actingAs($user)
                ->put(route('konsumen.profil.update'), $this->payload())
                ->assertForbidden();
        }
    }

    public function test_konsumen_can_view_profile_page_with_own_data(): void
    {
        $konsumen = $this->konsumen([
            'nama' => 'Konsumen Contoh',
            'username' => 'konsumen_contoh',
            'email' => 'konsumen@example.test',
            'no_hp' => '081200001111',
        ]);

        $this->actingAs($konsumen)
            ->get(route('konsumen.profil.edit'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Konsumen Contoh')
            ->assertSee('konsumen_contoh')
            ->assertSee('konsumen@example.test')
            ->assertSee('081200001111');
    }

    public function test_konsumen_can_update_profile_data(): void
    {
        $konsumen = $this->konsumen();

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload())
            ->assertRedirect(route('konsumen.profil.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $konsumen->id,
            'nama' => 'Nama Baru Konsumen',
            'email' => 'nama.baru@pumastarjaya.test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Baru No. 1, Kota Metro',
            'level' => User::ROLE_KONSUMEN,
        ]);
    }

    public function test_username_is_not_changed_through_profile_form(): void
    {
        $konsumen = $this->konsumen(['username' => 'username_asli']);

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload([
                'username' => 'username_bajakan',
            ]))
            ->assertRedirect(route('konsumen.profil.edit'));

        $this->assertSame('username_asli', $konsumen->fresh()->username);
    }

    public function test_email_must_be_unique_among_users(): void
    {
        $konsumen = $this->konsumen(['email' => 'milik.saya@example.test']);
        User::factory()->create([
            'level' => User::ROLE_KONSUMEN,
            'email' => 'sudah.dipakai@example.test',
        ]);

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload([
                'email' => 'sudah.dipakai@example.test',
            ]))
            ->assertSessionHasErrors('email');

        $this->assertSame('milik.saya@example.test', $konsumen->fresh()->email);
    }

    public function test_konsumen_can_keep_their_own_email(): void
    {
        $konsumen = $this->konsumen(['email' => 'milik.saya@example.test']);

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload([
                'email' => 'milik.saya@example.test',
            ]))
            ->assertRedirect(route('konsumen.profil.edit'))
            ->assertSessionHasNoErrors();
    }

    public function test_profile_required_fields_are_validated(): void
    {
        $konsumen = $this->konsumen();

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), [
                'nama' => '',
                'email' => '',
                'no_hp' => '',
            ])
            ->assertSessionHasErrors(['nama', 'email', 'no_hp']);
    }

    public function test_konsumen_can_change_password_with_correct_old_password(): void
    {
        $konsumen = $this->konsumen();

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload([
                'password_lama' => 'password',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ]))
            ->assertRedirect(route('konsumen.profil.edit'))
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('passwordbaru123', $konsumen->fresh()->password));
    }

    public function test_password_change_requires_correct_old_password(): void
    {
        $konsumen = $this->konsumen();

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload([
                'password_lama' => 'password-salah',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ]))
            ->assertSessionHasErrors('password_lama');

        $this->assertTrue(Hash::check('password', $konsumen->fresh()->password));
    }

    public function test_password_change_requires_old_password(): void
    {
        $konsumen = $this->konsumen();

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload([
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ]))
            ->assertSessionHasErrors('password_lama');

        $this->assertTrue(Hash::check('password', $konsumen->fresh()->password));
    }

    public function test_password_change_requires_matching_confirmation(): void
    {
        $konsumen = $this->konsumen();

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload([
                'password_lama' => 'password',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbeda123',
            ]))
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $konsumen->fresh()->password));
    }

    public function test_password_change_requires_minimum_length(): void
    {
        $konsumen = $this->konsumen();

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload([
                'password_lama' => 'password',
                'password' => '123',
                'password_confirmation' => '123',
            ]))
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $konsumen->fresh()->password));
    }

    public function test_profile_update_without_password_keeps_current_password(): void
    {
        $konsumen = $this->konsumen();

        $this->actingAs($konsumen)
            ->put(route('konsumen.profil.update'), $this->payload())
            ->assertRedirect(route('konsumen.profil.edit'))
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('password', $konsumen->fresh()->password));
    }
}
