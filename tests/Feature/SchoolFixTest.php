<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Building;
use App\Models\Report;
use App\Models\ReportDecision;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolFixTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_correctly(): void
    {
        $this->get('/')->assertOk()->assertSee('SchoolFix')->assertSee('Ruang belajar yang baik');
        $this->get('/login')->assertOk()->assertSee('Masuk ke SchoolFix');
        $this->get('/register')->assertOk()->assertSee('Buat akun pelapor');
    }

    public function test_users_can_login_with_username_and_route_to_role_workspace(): void
    {
        $this->post('/login', [
            'login' => 'dimas.sarpras',
            'password' => 'password',
        ])->assertRedirect('/workspace');

        $this->get('/ringkasan')->assertOk()->assertSee('Fasilitas terpantau. Tindakan terarah.');
        $this->get('/lokasi')->assertOk()->assertSee('Gedung & ruangan');
        $this->get('/katalog')->assertOk()->assertSee('Katalog sarana & prasarana');
        $this->get('/inventaris')->assertOk()->assertSee('INV-PRJ-024');
        $this->get('/antrean-laporan')->assertOk()->assertSee('SF-2611-044');
        $this->get('/pembelian')->assertOk()->assertSee('TRX-2611-019');
    }

    public function test_pelapor_can_register_create_report_and_track_it(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => 'siswa.baru@sekolah.sch.id',
            'username' => 'siswa.baru',
            'role' => 'siswa',
            'kelas' => 'X-1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'agree' => '1',
        ]);

        $response->assertRedirect('/laporan-saya');
        $this->assertDatabaseHas('users', ['username' => 'siswa.baru', 'role' => 'siswa', 'kelas' => 'X-1']);

        $building = Building::first();
        $room = Room::where('building_id', $building->id)->first();
        $asset = Asset::first();

        $createResponse = $this->post('/laporan', [
            'building_id' => $building->id,
            'room_id' => $room->id,
            'facility_type' => 'sarana',
            'asset_id' => $asset->id,
            'title' => 'Kabel HDMI putus',
            'description' => 'Kabel HDMI di meja guru tidak terdeteksi.',
            'priority' => 'tinggi',
        ]);

        $report = Report::where('title', 'Kabel HDMI putus')->first();
        $this->assertNotNull($report);
        $createResponse->assertRedirect(route('reports.track', $report));
        $this->get(route('reports.track', $report))->assertOk()->assertSee('Kabel HDMI putus');
    }

    public function test_pimpinan_petugas_and_admin_sistem_workspaces_work(): void
    {
        $pimpinan = User::where('username', 'ratna.pimpinan')->first();
        $this->actingAs($pimpinan)->get('/persetujuan')->assertOk()->assertSee('KEP-2611-038');

        $decision = ReportDecision::where('code', 'KEP-2611-038')->first();
        $this->actingAs($pimpinan)->post(route('approvals.decide', $decision), [
            'action' => 'setujui',
            'approval_notes' => 'Disetujui untuk pengadaan.',
        ])->assertRedirect();
        $this->assertEquals('disetujui', $decision->fresh()->approval_status);

        $petugas = User::where('username', 'budi.petugas')->first();
        $this->actingAs($petugas)->get('/pekerjaan')->assertOk()->assertSee('Tuntaskan pekerjaan, catat hasilnya.');

        $adminSistem = User::where('username', 'admin.sistem')->first();
        $this->actingAs($adminSistem)->get('/pengguna')->assertOk()->assertSee('Dimas Pratama');
        $this->actingAs($adminSistem)->get('/pengaturan')->assertOk()->assertSee('Pengaturan sistem');

        $rina = User::where('username', 'rina.guru')->first();
        $this->actingAs($rina)->get('/ruangan-saya')->assertOk()->assertSee('Lab PPLG 1');
    }
}
