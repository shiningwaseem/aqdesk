<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();

            $table->string('site_name')
                ->default('AQDesk');

            $table->string('default_title')
                ->nullable();

            $table->text('default_description')
                ->nullable();

            $table->text('default_keywords')
                ->nullable();

            $table->boolean('robots_index')
                ->default(true);

            $table->boolean('robots_follow')
                ->default(true);

            $table->string('og_image_path')
                ->nullable();

            $table->string('twitter_card')
                ->default('summary_large_image');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_settings');
    }
};