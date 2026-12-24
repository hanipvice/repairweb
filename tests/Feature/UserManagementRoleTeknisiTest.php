<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Peran yang bisa disimpan harus bisa diwakili form: kalau tidak ada option
 * yang terpilih, browser mengirim option pertama (Administrator).
 */
class UserManagementRoleTeknisiTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'administrator']);
    }

    /** @test */
    public function form_edit_memilih_option_teknisi_untuk_user_teknisi()
    {
        $teknisi = User::factory()->create(['role' => 'teknisi']);

        $html = $this->actingAs($this->admin())
            ->get(route('user-management.edit', $teknisi->id))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/<option value="teknisi"\s+selected\s*>/', $html);
        $this->assertSame(1, preg_match_all('/<option[^>]*\sselected[\s>]/', $html));
    }

    /** @test */
    public function form_create_menawarkan_option_teknisi()
    {
        $this->actingAs($this->admin())
            ->get(route('user-management.create'))
            ->assertOk()
            ->assertSee('<option value="teknisi"', false);
    }

    /** @test */
    public function daftar_user_memberi_badge_teknisi_bukan_viewer()
    {
        $admin = $this->admin();
        $teknisi = User::factory()->create(['role' => 'teknisi']);

        $data = $this->actingAs($admin)
            ->postJson(route('user-management.data'), ['start' => 0, 'length' => 10])
            ->assertOk()
            ->json('data');

        $baris = collect($data)->firstWhere('id', $teknisi->id);

        $this->assertSame('<span class="badge badge-warning">Teknisi</span>', $baris['role']);
    }

    /** @test */
    public function form_edit_tidak_jatuh_ke_administrator_bila_peran_tak_ada_di_option()
    {
        // Enum MySQL menolak peran asing, jadi perannya hanya diisi di memori:
        // meniru peran baru di enum yang belum punya option.
        $user = User::factory()->create();
        $user->role = 'kurir';

        $this->actingAs($this->admin());
        $html = view('user_management.edit', compact('user'))->withErrors([])->render();

        $this->assertSame(0, preg_match_all('/<option[^>]*\sselected[\s>]/', $html));
        // Tanpa ada yang terpilih, browser mengambil option pertama: harus yang kosong.
        $this->assertMatchesRegularExpression('/<select[^>]*id="role"[^>]*>\s*<option value="">/', $html);
    }
}
