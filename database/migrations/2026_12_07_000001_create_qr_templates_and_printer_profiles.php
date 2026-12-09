<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., 'default', 'kantor-pusat', 'cabang-1'
            $table->string('label'); // e.g., 'Template Default', 'Kantor Pusat'
            $table->boolean('is_active')->default(false);
            $table->json('positions')->nullable(); // signature positions: {'menerima': {'x': 10, 'y': 85}, 'menyetujui': {...}, ...}
            $table->json('qr_size')->nullable(); // {'width': 15, 'height': 15}
            $table->json('form_size')->nullable(); // {'width': 210, 'height': 105}
            $table->string('background_image')->nullable(); // path to scanned form image
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('printer_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., 'epson-l3110-kantor', 'hp-laserjet-gudang'
            $table->string('label'); // e.g., 'Epson L3110 Kantor Pusat'
            $table->string('paper_size')->default('A4'); // A4, Custom, etc.
            $table->json('offset')->nullable(); // {'x': 0, 'y': 0} in mm
            $table->float('scale')->default(1.0); // 1.0 = 100%
            $table->string('print_method')->default('overlay'); // 'direct' | 'overlay'
            $table->json('a4_form_position')->nullable(); // for overlay method: {'x': 0, 'y': 0, 'rotation': 0}
            $table->boolean('is_default')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Add template_id and printer_profile_id to approval_requests if needed for tracking
        Schema::table('approval_requests', function (Blueprint $table) {
            $table->foreignId('qr_template_id')->nullable()->constrained()->nullOnDelete()->after('qr_verification_id');
            $table->foreignId('printer_profile_id')->nullable()->constrained()->nullOnDelete()->after('qr_template_id');
        });
    }

    public function down(): void
    {
        Schema::table('approval_requests', function (Blueprint $table) {
            $table->dropForeign(['qr_template_id']);
            $table->dropForeign(['printer_profile_id']);
            $table->dropColumn(['qr_template_id', 'printer_profile_id']);
        });
        Schema::dropIfExists('printer_profiles');
        Schema::dropIfExists('qr_templates');
    }
};
