<?php

// database/migrations/2025_08_22_000001_add_hero_controls_to_blogs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('hero_mobile_image_path')->nullable()->after('image_path');
            $table->decimal('hero_pos_x', 5, 2)->default(50)->after('hero_mobile_image_path'); // %
            $table->decimal('hero_pos_y', 5, 2)->default(50)->after('hero_pos_x');            // %
            $table->decimal('hero_overlay', 3, 2)->default(0.35)->after('hero_pos_y');        // 0–1
            $table->string('hero_h_desktop')->nullable()->after('hero_overlay');              // e.g. "70vh"
            $table->string('hero_h_mobile')->nullable()->after('hero_h_desktop');             // e.g. "60vh"
            $table->string('hero_h_align', 10)->default('center')->after('hero_h_mobile');    // left|center|right
            $table->string('hero_v_align', 10)->default('middle')->after('hero_h_align');     // top|middle|bottom
            $table->string('hero_text_color', 20)->nullable()->after('hero_v_align');         // e.g. "#ffffff"
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn([
                'hero_mobile_image_path','hero_pos_x','hero_pos_y','hero_overlay',
                'hero_h_desktop','hero_h_mobile','hero_h_align','hero_v_align','hero_text_color'
            ]);
        });
    }
};
