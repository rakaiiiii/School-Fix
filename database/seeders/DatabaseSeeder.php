<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\Building;
use App\Models\CatalogItem;
use App\Models\FacilityCategory;
use App\Models\Infrastructure;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Rayon;
use App\Models\Report;
use App\Models\ReportDecision;
use App\Models\ReportHistory;
use App\Models\Room;
use App\Models\User;
use App\Models\WorkAssignment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // Users across all roles
        $adminSistem = User::create([
            'name' => 'Admin Sistem',
            'username' => 'admin.sistem',
            'email' => 'admin@sekolah.sch.id',
            'phone' => '081234567890',
            'role' => 'admin_sistem',
            'is_active' => true,
            'password' => $password,
        ]);

        $adminSarpras = User::create([
            'name' => 'Dimas Pratama',
            'username' => 'dimas.sarpras',
            'email' => 'dimas@sekolah.sch.id',
            'phone' => '081234567891',
            'role' => 'admin_sarpras',
            'is_active' => true,
            'password' => $password,
        ]);

        $pimpinan = User::create([
            'name' => 'Ratna Wulandari',
            'username' => 'ratna.pimpinan',
            'email' => 'ratna@sekolah.sch.id',
            'phone' => '081234567892',
            'role' => 'pimpinan',
            'is_active' => true,
            'password' => $password,
        ]);

        $petugas = User::create([
            'name' => 'Budi Santoso',
            'username' => 'budi.petugas',
            'email' => 'budi@sekolah.sch.id',
            'phone' => '081234567893',
            'role' => 'petugas',
            'is_active' => true,
            'password' => $password,
        ]);

        $rina = User::create([
            'name' => 'Rina Kurniasih',
            'username' => 'rina.guru',
            'email' => 'rina@sekolah.sch.id',
            'phone' => '081234567894',
            'role' => 'guru',
            'is_active' => true,
            'password' => $password,
        ]);

        $agus = User::create([
            'name' => 'Agus Hidayat',
            'username' => 'agus.guru',
            'email' => 'agus@sekolah.sch.id',
            'role' => 'guru',
            'is_active' => true,
            'password' => $password,
        ]);

        $dewi = User::create([
            'name' => 'Dewi Lestari',
            'username' => 'dewi.guru',
            'email' => 'dewi@sekolah.sch.id',
            'role' => 'guru',
            'is_active' => true,
            'password' => $password,
        ]);

        $siti = User::create([
            'name' => 'Siti Aminah',
            'username' => 'siti.guru',
            'email' => 'siti@sekolah.sch.id',
            'role' => 'guru',
            'is_active' => true,
            'password' => $password,
        ]);

        $nadia = User::create([
            'name' => 'Nadia Putri',
            'username' => 'nadia.guru',
            'email' => 'nadia@sekolah.sch.id',
            'role' => 'guru',
            'is_active' => true,
            'password' => $password,
        ]);

        $fajar = User::create([
            'name' => 'Fajar Ramadhan',
            'username' => 'fajar.xi2',
            'email' => 'fajar@sekolah.sch.id',
            'role' => 'siswa',
            'kelas' => 'XI-2',
            'is_active' => true,
            'password' => $password,
        ]);

        $naufal = User::create([
            'name' => 'Naufal Akbar',
            'username' => 'naufal.x4',
            'email' => 'naufal@sekolah.sch.id',
            'role' => 'siswa',
            'kelas' => 'X-4',
            'is_active' => true,
            'password' => $password,
        ]);

        // Rayons
        $cibedug = Rayon::create(['code' => 'RYN-CBD', 'name' => 'Rayon Cibedug', 'description' => 'Wilayah pembinaan rayon Cibedug']);
        $ciawi = Rayon::create(['code' => 'RYN-CIA', 'name' => 'Rayon Ciawi', 'description' => 'Wilayah pembinaan rayon Ciawi']);
        $cisarua = Rayon::create(['code' => 'RYN-CSR', 'name' => 'Rayon Cisarua', 'description' => 'Wilayah pembinaan rayon Cisarua']);

        // Buildings
        $gdA = Building::create(['code' => 'GD-A', 'name' => 'Gedung A', 'area' => 'Area utara', 'floors_count' => 2, 'is_active' => true]);
        $gdB = Building::create(['code' => 'GD-B', 'name' => 'Gedung B', 'area' => 'Area tengah', 'floors_count' => 2, 'is_active' => true]);
        $gdC = Building::create(['code' => 'GD-C', 'name' => 'Gedung C', 'area' => 'Area selatan', 'floors_count' => 2, 'is_active' => true]);
        $gdD = Building::create(['code' => 'GD-D', 'name' => 'Gedung D', 'area' => 'Area gudang & bengkel', 'floors_count' => 1, 'is_active' => true]);

        // Rooms
        $labPplg1 = Room::create([
            'building_id' => $gdA->id, 'rayon_id' => $cibedug->id, 'pic_user_id' => $rina->id,
            'code' => 'A-LAB-01', 'name' => 'Lab PPLG 1', 'floor' => 1,
            'function_type' => 'Laboratorium komputer', 'capacity' => 36, 'is_active' => true,
        ]);
        $labPplg2 = Room::create([
            'building_id' => $gdA->id, 'rayon_id' => $ciawi->id, 'pic_user_id' => $agus->id,
            'code' => 'A-LAB-02', 'name' => 'Lab PPLG 2', 'floor' => 1,
            'function_type' => 'Laboratorium komputer', 'capacity' => 36, 'is_active' => true,
        ]);
        $labIpa = Room::create([
            'building_id' => $gdA->id, 'rayon_id' => null, 'pic_user_id' => $dewi->id,
            'code' => 'A-LAB-03', 'name' => 'Lab IPA', 'floor' => 1,
            'function_type' => 'Laboratorium sains', 'capacity' => 32, 'is_active' => true,
        ]);
        $kelasX1 = Room::create([
            'building_id' => $gdA->id, 'rayon_id' => $cisarua->id, 'pic_user_id' => $nadia->id,
            'code' => 'A-KLS-01', 'name' => 'Kelas X-1', 'floor' => 2,
            'function_type' => 'Ruang kelas', 'capacity' => 36, 'is_active' => true,
        ]);
        $ruangGuru = Room::create([
            'building_id' => $gdA->id, 'rayon_id' => null, 'pic_user_id' => $siti->id,
            'code' => 'A-GUR-01', 'name' => 'Ruang guru', 'floor' => 2,
            'function_type' => 'Ruang kerja guru', 'capacity' => 40, 'is_active' => true,
        ]);
        $kelasXI2 = Room::create([
            'building_id' => $gdB->id, 'rayon_id' => $cibedug->id, 'pic_user_id' => $rina->id,
            'code' => 'B-KLS-02', 'name' => 'Kelas XI-2', 'floor' => 1,
            'function_type' => 'Ruang kelas', 'capacity' => 36, 'is_active' => true,
        ]);
        $kelasX3 = Room::create([
            'building_id' => $gdB->id, 'rayon_id' => $ciawi->id, 'pic_user_id' => null,
            'code' => 'B-KLS-03', 'name' => 'Kelas X-3', 'floor' => 1,
            'function_type' => 'Ruang kelas', 'capacity' => 36, 'is_active' => true,
        ]);
        $kelasX4 = Room::create([
            'building_id' => $gdB->id, 'rayon_id' => null, 'pic_user_id' => null,
            'code' => 'B-KLS-04', 'name' => 'Kelas X-4', 'floor' => 2,
            'function_type' => 'Ruang kelas', 'capacity' => 36, 'is_active' => true,
        ]);
        $ruangAdmin = Room::create([
            'building_id' => $gdB->id, 'rayon_id' => null, 'pic_user_id' => $adminSarpras->id,
            'code' => 'B-ADM-01', 'name' => 'Ruang administrasi', 'floor' => 1,
            'function_type' => 'Ruang tata usaha', 'capacity' => 12, 'is_active' => true,
        ]);
        $toiletSiswa = Room::create([
            'building_id' => $gdC->id, 'rayon_id' => null, 'pic_user_id' => null,
            'code' => 'C-SNT-01', 'name' => 'Toilet siswa', 'floor' => 1,
            'function_type' => 'Sanitasi', 'capacity' => 10, 'is_active' => true,
        ]);
        $gudangSarpras = Room::create([
            'building_id' => $gdD->id, 'rayon_id' => null, 'pic_user_id' => $adminSarpras->id,
            'code' => 'D-GDG-01', 'name' => 'Gudang sarpras', 'floor' => 1,
            'function_type' => 'Penyimpanan aset', 'capacity' => 200, 'is_active' => true,
        ]);

        // Categories
        $catElektronik = FacilityCategory::create(['facility_type' => 'sarana', 'name' => 'Elektronik', 'slug' => 'elektronik']);
        $catKomputer = FacilityCategory::create(['facility_type' => 'sarana', 'name' => 'Komputer', 'slug' => 'komputer']);
        $catMebel = FacilityCategory::create(['facility_type' => 'sarana', 'name' => 'Mebel', 'slug' => 'mebel']);
        $catBangunan = FacilityCategory::create(['facility_type' => 'prasarana', 'name' => 'Bangunan', 'slug' => 'bangunan']);
        $catListrik = FacilityCategory::create(['facility_type' => 'prasarana', 'name' => 'Instalasi listrik', 'slug' => 'instalasi-listrik']);
        $catSanitasi = FacilityCategory::create(['facility_type' => 'prasarana', 'name' => 'Sanitasi', 'slug' => 'sanitasi']);

        // Catalog Items
        $altPrj = CatalogItem::create(['facility_category_id' => $catElektronik->id, 'code' => 'ALT-PRJ', 'name' => 'Proyektor', 'specification' => 'Epson · resolusi XGA', 'unit' => 'unit']);
        $altKmp = CatalogItem::create(['facility_category_id' => $catKomputer->id, 'code' => 'ALT-KMP', 'name' => 'Komputer', 'specification' => 'Lenovo · RAM 8 GB', 'unit' => 'unit']);
        $altLtp = CatalogItem::create(['facility_category_id' => $catKomputer->id, 'code' => 'ALT-LTP', 'name' => 'Laptop', 'specification' => 'Merek beragam', 'unit' => 'unit']);
        $altMja = CatalogItem::create(['facility_category_id' => $catMebel->id, 'code' => 'ALT-MJA', 'name' => 'Meja', 'specification' => 'Kayu / rangka besi', 'unit' => 'unit']);
        $altKrs = CatalogItem::create(['facility_category_id' => $catMebel->id, 'code' => 'ALT-KRS', 'name' => 'Kursi', 'specification' => 'Kursi siswa', 'unit' => 'unit']);
        $altPrn = CatalogItem::create(['facility_category_id' => $catElektronik->id, 'code' => 'ALT-PRN', 'name' => 'Printer', 'specification' => 'Inkjet / laser', 'unit' => 'unit']);

        $prsAtp = CatalogItem::create(['facility_category_id' => $catBangunan->id, 'code' => 'PRS-ATP', 'name' => 'Atap', 'specification' => 'Penutup atap bangunan', 'unit' => 'm²']);
        $prsLst = CatalogItem::create(['facility_category_id' => $catListrik->id, 'code' => 'PRS-LST', 'name' => 'Stopkontak', 'specification' => 'Instalasi daya listrik', 'unit' => 'titik']);
        $prsPnt = CatalogItem::create(['facility_category_id' => $catBangunan->id, 'code' => 'PRS-PNT', 'name' => 'Pintu', 'specification' => 'Daun & engsel pintu', 'unit' => 'unit']);
        $prsJrg = CatalogItem::create(['facility_category_id' => $catListrik->id, 'code' => 'PRS-JRG', 'name' => 'Jaringan LAN', 'specification' => 'Titik kabel UTP Cat6', 'unit' => 'titik']);
        $prsSnt = CatalogItem::create(['facility_category_id' => $catSanitasi->id, 'code' => 'PRS-SNT', 'name' => 'Toilet', 'specification' => 'Sanitasi kamar mandi', 'unit' => 'unit']);
        $prsPlf = CatalogItem::create(['facility_category_id' => $catBangunan->id, 'code' => 'PRS-PLF', 'name' => 'Plafon', 'specification' => 'Langit-langit bangunan', 'unit' => 'm²']);

        // Assets (Sarana)
        $invPrj024 = Asset::create([
            'catalog_item_id' => $altPrj->id, 'building_id' => $gdA->id, 'room_id' => $labPplg1->id,
            'code' => 'INV-PRJ-024', 'name' => 'Proyektor Epson EB-X500', 'serial_number' => 'X5JF2400182',
            'acquisition_date' => '2023-07-12', 'acquisition_source' => 'pembelian', 'acquisition_price' => 6500000,
            'condition' => 'rusak_berat', 'usage_status' => 'digunakan',
        ]);
        $invPc101 = Asset::create([
            'catalog_item_id' => $altKmp->id, 'building_id' => $gdA->id, 'room_id' => $labPplg1->id,
            'code' => 'INV-PC-101', 'name' => 'Komputer Lenovo ThinkCentre', 'serial_number' => 'LNTC240101',
            'acquisition_date' => '2024-01-15', 'acquisition_source' => 'pembelian', 'acquisition_price' => 8200000,
            'condition' => 'baik', 'usage_status' => 'digunakan',
        ]);
        $invKr121 = Asset::create([
            'catalog_item_id' => $altKrs->id, 'building_id' => $gdA->id, 'room_id' => $labPplg1->id,
            'code' => 'INV-KR-121', 'name' => 'Kursi belajar 01', 'serial_number' => null,
            'acquisition_date' => '2022-08-01', 'acquisition_source' => 'pembelian', 'acquisition_price' => 350000,
            'condition' => 'rusak_ringan', 'usage_status' => 'digunakan',
        ]);
        $invPrj023 = Asset::create([
            'catalog_item_id' => $altPrj->id, 'building_id' => $gdA->id, 'room_id' => $labPplg2->id,
            'code' => 'INV-PRJ-023', 'name' => 'Proyektor Epson EB-X500', 'serial_number' => 'X5JF2400181',
            'acquisition_date' => '2023-07-12', 'acquisition_source' => 'pembelian', 'acquisition_price' => 6500000,
            'condition' => 'baik', 'usage_status' => 'digunakan',
        ]);
        $invPrn012 = Asset::create([
            'catalog_item_id' => $altPrn->id, 'building_id' => $gdA->id, 'room_id' => $ruangGuru->id,
            'code' => 'INV-PRN-012', 'name' => 'Printer Epson L3210', 'serial_number' => 'X8PL321024012',
            'acquisition_date' => '2024-03-10', 'acquisition_source' => 'pembelian', 'acquisition_price' => 2450000,
            'condition' => 'baik', 'usage_status' => 'tersedia',
        ]);
        $invPrn008 = Asset::create([
            'catalog_item_id' => $altPrn->id, 'building_id' => $gdA->id, 'room_id' => $labPplg2->id,
            'code' => 'INV-PRN-008', 'name' => 'Printer Epson L3110', 'serial_number' => 'X8PL311021008',
            'acquisition_date' => '2021-05-10', 'acquisition_source' => 'pembelian', 'acquisition_price' => 2100000,
            'condition' => 'rusak_berat', 'usage_status' => 'digunakan',
        ]);
        $invLtp048 = Asset::create([
            'catalog_item_id' => $altLtp->id, 'building_id' => $gdB->id, 'room_id' => $ruangAdmin->id,
            'code' => 'INV-LTP-048', 'name' => 'Laptop Lenovo V14', 'serial_number' => 'LNV140048',
            'acquisition_date' => '2024-06-20', 'acquisition_source' => 'pembelian', 'acquisition_price' => 7000000,
            'condition' => 'baik', 'usage_status' => 'digunakan',
        ]);
        $invKr309 = Asset::create([
            'catalog_item_id' => $altKrs->id, 'building_id' => $gdB->id, 'room_id' => $kelasX4->id,
            'code' => 'INV-KR-309', 'name' => 'Kursi siswa 09', 'serial_number' => null,
            'acquisition_date' => '2022-08-01', 'acquisition_source' => 'pembelian', 'acquisition_price' => 350000,
            'condition' => 'rusak_ringan', 'usage_status' => 'digunakan',
        ]);

        // Asset Mutations for INV-PRJ-024
        AssetMutation::create([
            'asset_id' => $invPrj024->id, 'from_room_id' => $ruangAdmin->id, 'to_room_id' => $gudangSarpras->id,
            'recorded_by' => $adminSarpras->id, 'moved_at' => '2023-07-12 09:00:00', 'notes' => 'Penerimaan awal masuk gudang sarpras',
        ]);
        AssetMutation::create([
            'asset_id' => $invPrj024->id, 'from_room_id' => $gudangSarpras->id, 'to_room_id' => $labPplg1->id,
            'recorded_by' => $adminSarpras->id, 'moved_at' => '2024-07-15 10:20:00', 'notes' => 'Penempatan untuk pembelajaran Lab PPLG 1',
        ]);

        // Infrastructures (Prasarana)
        Infrastructure::create([
            'catalog_item_id' => $prsAtp->id, 'building_id' => $gdA->id, 'room_id' => null,
            'code' => 'PRS-ATP-001', 'name' => 'Atap · Bangunan', 'scope' => 'gedung', 'quantity_label' => '240 m²', 'condition' => 'baik',
        ]);
        $prsLst018 = Infrastructure::create([
            'catalog_item_id' => $prsLst->id, 'building_id' => $gdB->id, 'room_id' => $kelasXI2->id,
            'code' => 'PRS-LST-018', 'name' => 'Stopkontak · Instalasi listrik', 'scope' => 'ruangan', 'quantity_label' => '6 titik', 'condition' => 'rusak_berat',
        ]);
        $prsPnt006 = Infrastructure::create([
            'catalog_item_id' => $prsPnt->id, 'building_id' => $gdA->id, 'room_id' => $labIpa->id,
            'code' => 'PRS-PNT-006', 'name' => 'Pintu · Bangunan', 'scope' => 'ruangan', 'quantity_label' => '1 unit', 'condition' => 'rusak_ringan',
        ]);
        $prsJrg011 = Infrastructure::create([
            'catalog_item_id' => $prsJrg->id, 'building_id' => $gdA->id, 'room_id' => $labPplg1->id,
            'code' => 'PRS-JRG-011', 'name' => 'Jaringan LAN · Instalasi listrik', 'scope' => 'ruangan', 'quantity_label' => '36 titik', 'condition' => 'baik',
        ]);
        Infrastructure::create([
            'catalog_item_id' => $prsSnt->id, 'building_id' => $gdC->id, 'room_id' => $toiletSiswa->id,
            'code' => 'PRS-SNT-004', 'name' => 'Toilet · Sanitasi', 'scope' => 'ruangan', 'quantity_label' => '4 unit', 'condition' => 'baik',
        ]);
        Infrastructure::create([
            'catalog_item_id' => $prsPlf->id, 'building_id' => $gdB->id, 'room_id' => null,
            'code' => 'PRS-PLF-003', 'name' => 'Plafon · Bangunan', 'scope' => 'gedung', 'quantity_label' => '180 m²', 'condition' => 'baik',
        ]);
        $prsPnt012 = Infrastructure::create([
            'catalog_item_id' => $prsPnt->id, 'building_id' => $gdB->id, 'room_id' => $kelasX3->id,
            'code' => 'PRS-PNT-012', 'name' => 'Kunci pintu · Bangunan', 'scope' => 'ruangan', 'quantity_label' => '1 unit', 'condition' => 'rusak_ringan',
        ]);

        // Reports
        $rep044 = Report::create([
            'code' => 'SF-2611-044', 'reporter_id' => $fajar->id, 'building_id' => $gdB->id, 'room_id' => $kelasXI2->id,
            'facility_type' => 'prasarana', 'infrastructure_id' => $prsLst018->id,
            'title' => 'Stopkontak mengeluarkan percikan',
            'description' => 'Stopkontak di dinding belakang kelas mengeluarkan percikan kecil saat colokan dipasang.',
            'priority' => 'darurat', 'status' => 'menunggu', 'reported_at' => '2026-11-25 08:45:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep044->id, 'user_id' => $fajar->id, 'status' => 'menunggu',
            'notes' => 'Laporan diterima dengan kode SF-2611-044.', 'logged_at' => '2026-11-25 08:45:00',
        ]);

        $rep042 = Report::create([
            'code' => 'SF-2611-042', 'reporter_id' => $rina->id, 'building_id' => $gdA->id, 'room_id' => $labPplg1->id,
            'facility_type' => 'sarana', 'asset_id' => $invPrj024->id,
            'title' => 'Proyektor tidak menampilkan gambar',
            'description' => 'Proyektor menyala, tetapi gambar tidak muncul. Indikator lampu menyala merah.',
            'priority' => 'tinggi', 'status' => 'diproses', 'reported_at' => '2026-11-24 09:15:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep042->id, 'user_id' => $rina->id, 'status' => 'menunggu',
            'notes' => 'Laporan diterima dengan kode SF-2611-042.', 'logged_at' => '2026-11-24 09:15:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep042->id, 'user_id' => $adminSarpras->id, 'status' => 'diverifikasi',
            'notes' => 'Lokasi dan aset sesuai. Lampu bermasalah.', 'logged_at' => '2026-11-25 10:00:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep042->id, 'user_id' => $adminSarpras->id, 'status' => 'menunggu_tindakan',
            'notes' => 'Perbaikan + pembelian sparepart diajukan.', 'logged_at' => '2026-11-25 11:20:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep042->id, 'user_id' => $pimpinan->id, 'status' => 'menunggu_pengadaan',
            'notes' => 'Pengadaan sparepart disetujui pimpinan.', 'logged_at' => '2026-11-26 10:15:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep042->id, 'user_id' => $petugas->id, 'status' => 'diproses',
            'notes' => 'Penggantian lampu dimulai.', 'logged_at' => '2026-11-28 08:30:00',
        ]);

        $kep042 = ReportDecision::create([
            'report_id' => $rep042->id, 'code' => 'KEP-2611-042', 'decided_by' => $adminSarpras->id,
            'location_verified' => true, 'damage_confirmed' => true,
            'decision_type' => 'perbaikan_sparepart',
            'verification_reason' => 'Lampu proyektor rusak. Unit masih layak digunakan setelah penggantian lampu.',
            'estimated_cost' => 1250000, 'approval_mode' => 'ajukan_pimpinan', 'approval_status' => 'disetujui',
            'approved_by' => $pimpinan->id, 'approved_at' => '2026-11-26 10:15:00',
            'approval_notes' => 'Setujui penggantian lampu. Gunakan sparepart sesuai spesifikasi.',
            'planned_item_name' => 'Lampu proyektor Epson ELPLP97', 'planned_qty' => 1,
        ]);

        $trx019 = Purchase::create([
            'code' => 'TRX-2611-019', 'decision_id' => $kep042->id, 'recorded_by' => $adminSarpras->id,
            'purchase_type' => 'sparepart', 'purchase_date' => '2026-11-27',
            'vendor_name' => 'Toko Sinar Elektronik', 'invoice_number' => 'SE-271126-019',
            'total_amount' => 1250000, 'is_received' => true,
        ]);
        PurchaseItem::create([
            'purchase_id' => $trx019->id, 'item_name' => 'Lampu Epson ELPLP97', 'qty' => 1,
            'unit_price' => 1250000, 'subtotal' => 1250000,
        ]);

        WorkAssignment::create([
            'code' => 'TGS-2611-018', 'report_id' => $rep042->id, 'decision_id' => $kep042->id,
            'technician_id' => $petugas->id, 'assigned_by' => $adminSarpras->id,
            'instruction' => 'Ganti lampu setelah sparepart diterima. Uji gambar selama 15 menit.',
            'due_date' => '2026-11-30', 'status' => 'selesai', 'completed_at' => '2026-11-30 10:00:00',
            'work_result' => 'Lampu Epson ELPLP97 diganti. Filter dibersihkan dan gambar diuji normal.',
        ]);

        // Pending approval example (KEP-2611-038)
        $rep038 = Report::create([
            'code' => 'SF-2611-038', 'reporter_id' => $agus->id, 'building_id' => $gdA->id, 'room_id' => $labPplg2->id,
            'facility_type' => 'sarana', 'asset_id' => $invPrn008->id,
            'title' => 'Printer Lab PPLG 2 mati total',
            'description' => 'Printer tidak menyala sama sekali dan komponen utama sudah aus.',
            'priority' => 'tinggi', 'status' => 'menunggu_pengadaan', 'reported_at' => '2026-11-19 10:00:00',
        ]);
        $kep038 = ReportDecision::create([
            'report_id' => $rep038->id, 'code' => 'KEP-2611-038', 'decided_by' => $adminSarpras->id,
            'location_verified' => true, 'damage_confirmed' => true,
            'decision_type' => 'pengadaan_baru',
            'verification_reason' => 'Unit lama tidak layak diperbaiki. Perlu pengadaan unit baru.',
            'estimated_cost' => 2500000, 'approval_mode' => 'ajukan_pimpinan', 'approval_status' => 'menunggu_persetujuan',
            'planned_item_name' => 'Printer Epson L3210', 'planned_qty' => 1,
        ]);

        // Waiting verification reports
        $rep039 = Report::create([
            'code' => 'SF-2611-039', 'reporter_id' => $dewi->id, 'building_id' => $gdA->id, 'room_id' => $labIpa->id,
            'facility_type' => 'prasarana', 'infrastructure_id' => $prsPnt006->id,
            'title' => 'Engsel pintu laboratorium lepas',
            'description' => 'Engsel bagian atas pintu laboratorium longgar sehingga pintu sulit ditutup.',
            'priority' => 'sedang', 'status' => 'menunggu', 'reported_at' => '2026-11-24 08:20:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep039->id, 'user_id' => $dewi->id, 'status' => 'menunggu',
            'notes' => 'Laporan diterima dengan kode SF-2611-039.', 'logged_at' => '2026-11-24 08:20:00',
        ]);

        $rep037 = Report::create([
            'code' => 'SF-2611-037', 'reporter_id' => $naufal->id, 'building_id' => $gdB->id, 'room_id' => $kelasX4->id,
            'facility_type' => 'sarana', 'asset_id' => $invKr309->id,
            'title' => 'Kaki kursi tidak stabil',
            'description' => 'Salah satu kaki kursi siswa bengkok dan goyang saat digunakan.',
            'priority' => 'sedang', 'status' => 'menunggu', 'reported_at' => '2026-11-23 13:10:00',
        ]);

        $rep041 = Report::create([
            'code' => 'SF-2611-041', 'reporter_id' => $rina->id, 'building_id' => $gdA->id, 'room_id' => $labPplg1->id,
            'facility_type' => 'sarana', 'asset_id' => $invKr121->id,
            'title' => 'Kursi belajar tidak stabil',
            'description' => 'Sandaran kursi belajar 01 di Lab PPLG 1 bautnya kendur.',
            'priority' => 'rendah', 'status' => 'menunggu', 'reported_at' => '2026-11-24 11:00:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep041->id, 'user_id' => $rina->id, 'status' => 'menunggu',
            'notes' => 'Laporan diterima dengan kode SF-2611-041.', 'logged_at' => '2026-11-24 11:00:00',
        ]);

        // Technician active task (SF-2611-040)
        $rep040 = Report::create([
            'code' => 'SF-2611-040', 'reporter_id' => $siti->id, 'building_id' => $gdB->id, 'room_id' => $kelasX3->id,
            'facility_type' => 'prasarana', 'infrastructure_id' => $prsPnt012->id,
            'title' => 'Perbaikan kunci pintu',
            'description' => 'Silinder kunci pintu kelas X-3 macet saat dikunci dari luar.',
            'priority' => 'sedang', 'status' => 'diproses', 'reported_at' => '2026-11-24 07:45:00',
        ]);
        $kep040 = ReportDecision::create([
            'report_id' => $rep040->id, 'code' => 'KEP-2611-040', 'decided_by' => $adminSarpras->id,
            'location_verified' => true, 'damage_confirmed' => true,
            'decision_type' => 'perbaikan', 'verification_reason' => 'Perbaikan silinder kunci pintu.',
            'estimated_cost' => 0, 'approval_mode' => 'langsung', 'approval_status' => 'tidak_perlu',
        ]);
        WorkAssignment::create([
            'code' => 'TGS-2611-017', 'report_id' => $rep040->id, 'decision_id' => $kep040->id,
            'technician_id' => $petugas->id, 'assigned_by' => $adminSarpras->id,
            'instruction' => 'Periksa dan lumasi atau kencangkan mekanisme kunci pintu Kelas X-3.',
            'due_date' => '2026-12-02', 'status' => 'belum_dimulai',
        ]);

        // Completed report (SF-2611-025)
        $rep025 = Report::create([
            'code' => 'SF-2611-025', 'reporter_id' => $rina->id, 'building_id' => $gdA->id, 'room_id' => $labPplg1->id,
            'facility_type' => 'prasarana', 'infrastructure_id' => $prsJrg011->id,
            'title' => 'Kabel jaringan terputus',
            'description' => 'Titik LAN meja 14 tidak mendeteksi koneksi.',
            'priority' => 'tinggi', 'status' => 'selesai', 'reported_at' => '2026-11-16 08:00:00',
            'closed_by' => $adminSarpras->id, 'closed_at' => '2026-11-18 14:30:00',
            'closing_notes' => 'Konektor RJ45 diganti dan diuji bersama PJ ruangan. Jaringan kembali berfungsi.',
        ]);
        ReportHistory::create([
            'report_id' => $rep025->id, 'user_id' => $rina->id, 'status' => 'menunggu',
            'notes' => 'Laporan diterima dengan kode SF-2611-025.', 'logged_at' => '2026-11-16 08:00:00',
        ]);
        ReportHistory::create([
            'report_id' => $rep025->id, 'user_id' => $adminSarpras->id, 'status' => 'selesai',
            'notes' => 'Jaringan kembali berfungsi.', 'logged_at' => '2026-11-18 14:30:00',
        ]);
    }
}
