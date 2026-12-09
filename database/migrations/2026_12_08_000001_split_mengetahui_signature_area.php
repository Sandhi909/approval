<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The "Mengetahui" signature block on the Bukti Uang Masuk/Keluar form has two
 * separate signature slots (Mengetahui 1 and Mengetahui 2). Older templates only
 * stored a single "mengetahui" entry, so split it into the two new areas.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('qr_templates')->get() as $row) {
            $positions = json_decode((string) $row->positions, true);

            if (! is_array($positions)) {
                continue;
            }

            $changed = false;

            if (array_key_exists('mengetahui', $positions)) {
                if (! array_key_exists('mengetahui_1', $positions)) {
                    $positions['mengetahui_1'] = ['x' => 88, 'y' => 87];
                }
                unset($positions['mengetahui']);
                $changed = true;
            }

            if (! array_key_exists('mengetahui_1', $positions)) {
                $positions['mengetahui_1'] = ['x' => 88, 'y' => 87];
                $changed = true;
            }

            if (! array_key_exists('mengetahui_2', $positions)) {
                $positions['mengetahui_2'] = ['x' => 127, 'y' => 87];
                $changed = true;
            }

            if ($changed) {
                DB::table('qr_templates')
                    ->where('id', $row->id)
                    ->update(['positions' => json_encode($positions)]);
            }
        }
    }

    public function down(): void
    {
        foreach (DB::table('qr_templates')->get() as $row) {
            $positions = json_decode((string) $row->positions, true);

            if (! is_array($positions) || ! array_key_exists('mengetahui_1', $positions)) {
                continue;
            }

            if (! array_key_exists('mengetahui', $positions)) {
                $positions['mengetahui'] = $positions['mengetahui_1'];
            }

            unset($positions['mengetahui_1'], $positions['mengetahui_2']);

            DB::table('qr_templates')
                ->where('id', $row->id)
                ->update(['positions' => json_encode($positions)]);
        }
    }
};
