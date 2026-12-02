<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rayons', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('buildings', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('area')->nullable();
            $table->unsignedInteger('floors_count')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rayon_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('pic_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedInteger('floor')->default(1);
            $table->string('function_type')->nullable();
            $table->unsignedInteger('capacity')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('facility_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('facility_type'); // sarana | prasarana
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('catalog_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('facility_category_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('specification')->nullable();
            $table->string('unit')->default('unit');
            $table->timestamps();
        });

        Schema::create('assets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('catalog_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('serial_number')->nullable();
            $table->date('acquisition_date')->nullable();
            $table->string('acquisition_source')->default('pembelian');
            $table->unsignedBigInteger('acquisition_price')->default(0);
            $table->string('condition')->default('baik'); // baik, rusak_ringan, rusak_berat, tidak_dapat_digunakan
            $table->string('usage_status')->default('digunakan'); // digunakan, tersedia, dalam_perbaikan, dihapuskan
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('infrastructures', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('catalog_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('scope')->default('ruangan'); // gedung | ruangan
            $table->string('quantity_label')->default('1 unit');
            $table->string('condition')->default('baik');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('asset_mutations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('to_room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('moved_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('reports', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('facility_type')->default('sarana'); // sarana | prasarana
            $table->foreignId('asset_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('infrastructure_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('priority')->default('sedang'); // rendah, sedang, tinggi, darurat
            $table->string('status')->default('menunggu'); // menunggu, diverifikasi, menunggu_tindakan, menunggu_pengadaan, diproses, selesai, ditolak
            $table->string('photo_path')->nullable();
            $table->timestamp('reported_at');
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('closed_at')->nullable();
            $table->text('closing_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('report_decisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->foreignId('decided_by')->constrained('users')->cascadeOnDelete();
            $table->boolean('location_verified')->default(true);
            $table->boolean('damage_confirmed')->default(true);
            $table->string('decision_type'); // perbaikan, pengadaan_baru, perbaikan_sparepart, tidak_ditindaklanjuti
            $table->text('verification_reason');
            $table->unsignedBigInteger('estimated_cost')->default(0);
            $table->string('approval_mode')->default('langsung'); // langsung | ajukan_pimpinan
            $table->string('approval_status')->default('tidak_perlu'); // tidak_perlu, menunggu_persetujuan, disetujui, ditolak
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();
            $table->string('planned_item_name')->nullable();
            $table->unsignedInteger('planned_qty')->default(1);
            $table->timestamps();
        });

        Schema::create('work_assignments', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('decision_id')->nullable()->constrained('report_decisions')->nullOnDelete();
            $table->foreignId('technician_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();
            $table->text('instruction');
            $table->date('due_date')->nullable();
            $table->string('status')->default('belum_dimulai'); // belum_dimulai, diproses, selesai
            $table->timestamp('completed_at')->nullable();
            $table->text('work_result')->nullable();
            $table->string('result_photo_path')->nullable();
            $table->timestamps();
        });

        Schema::create('purchases', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('decision_id')->nullable()->constrained('report_decisions')->nullOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->string('purchase_type')->default('sparepart'); // barang_baru | sparepart
            $table->date('purchase_date');
            $table->string('vendor_name');
            $table->string('invoice_number')->nullable();
            $table->unsignedBigInteger('total_amount')->default(0);
            $table->string('receipt_path')->nullable();
            $table->boolean('is_received')->default(false);
            $table->timestamps();
        });

        Schema::create('purchase_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $table->string('item_name');
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedBigInteger('unit_price')->default(0);
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->timestamps();
        });

        Schema::create('report_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status');
            $table->text('notes')->nullable();
            $table->timestamp('logged_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_histories');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('work_assignments');
        Schema::dropIfExists('report_decisions');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('asset_mutations');
        Schema::dropIfExists('infrastructures');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('catalog_items');
        Schema::dropIfExists('facility_categories');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('buildings');
        Schema::dropIfExists('rayons');
    }
};
