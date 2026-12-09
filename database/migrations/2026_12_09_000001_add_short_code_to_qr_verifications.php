<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qr_verifications', function (Blueprint $table) {
            $table->string('short_code', 12)->nullable()->after('token')->unique();
        });

        // Backfill a short code for every verification that already exists.
        DB::table('qr_verifications')->select('id')->orderBy('id')->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                do {
                    $code = bin2hex(random_bytes(5)); // 40-bit, URL friendly
                } while (DB::table('qr_verifications')->where('short_code', $code)->exists());

                DB::table('qr_verifications')->where('id', $row->id)->update(['short_code' => $code]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('qr_verifications', function (Blueprint $table) {
            $table->dropUnique(['short_code']);
            $table->dropColumn('short_code');
        });
    }
};
