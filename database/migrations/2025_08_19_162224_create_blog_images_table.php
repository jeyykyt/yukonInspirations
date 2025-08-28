<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ---- PATCH EXISTING blogs TABLE (ADD-ONLY) ----
        Schema::table('blogs', function (Blueprint $table) {
            // SEO fields
            if (!Schema::hasColumn('blogs', 'meta_title')) {
                $table->string('meta_title', 60)->nullable()->after('title');
            }

            if (!Schema::hasColumn('blogs', 'meta_description')) {
                $table->string('meta_description', 160)->nullable()->after('meta_title');
            } else {
                // tighten to 160 if previously longer
                // NOTE: requires doctrine/dbal to use ->change() reliably
                $table->string('meta_description', 160)->nullable()->change();
            }

            // Keep only hero_alt for main hero image
            if (!Schema::hasColumn('blogs', 'hero_alt')) {
                $table->string('hero_alt', 255)->nullable()->after('image_path');
            }

            // Extra image paths (you already have these; checks keep it safe)
            if (!Schema::hasColumn('blogs', 'first_image_path')) {
                $table->string('first_image_path')->nullable()->after('image_path');
            }
            if (!Schema::hasColumn('blogs', 'second_image_path')) {
                $table->string('second_image_path')->nullable()->after('first_image_path');
            }

            // SEO keyword buckets
            foreach ([
                         'seo_primary_keywords',
                         'seo_secondary_keywords',
                         'seo_longtail_phrases',
                         'seo_local_keywords',
                     ] as $json) {
                if (!Schema::hasColumn('blogs', $json)) {
                    $table->json($json)->nullable()->after('meta_description');
                }
            }

            // If you ever created these alts before, drop them.
            if (Schema::hasColumn('blogs', 'first_image_alt')) {
                $table->dropColumn('first_image_alt');
            }
            if (Schema::hasColumn('blogs', 'second_image_alt')) {
                $table->dropColumn('second_image_alt');
            }
        });

        // ---- CREATE blog_images TABLE (if missing) ----
        if (!Schema::hasTable('blog_images')) {
            Schema::create('blog_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('blog_id')->constrained()->cascadeOnDelete();
                $table->string('image_path');
                $table->string('alt')->nullable();
                $table->string('caption')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_images');
        // We won’t attempt to remove added columns from blogs on down()
    }
};
