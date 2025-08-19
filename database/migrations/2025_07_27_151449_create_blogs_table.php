<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('name')->nullable(); // Featured person's name
            $table->string('location')->nullable();
            $table->text('description'); // Full body text
            $table->text('excerpt')->nullable(); // Short version or teaser
            $table->string('meta_description')->nullable(); // SEO
            $table->string('image_path'); // path or URL to image
            $table->string('first_image_path')->nullable();   // new
            $table->string('second_image_path')->nullable();  // new
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->boolean('highlighted')->default(false); // Show on homepage
            $table->integer('priority')->default(0);
            $table->boolean('visible')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
