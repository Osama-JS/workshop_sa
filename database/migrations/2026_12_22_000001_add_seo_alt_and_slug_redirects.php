<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('image_alt_ar')->nullable()->after('image');
            $table->string('image_alt_en')->nullable()->after('image_alt_ar');
        });

        Schema::table('portfolios', function (Blueprint $table) {
            $table->string('image_alt_ar')->nullable()->after('main_image');
            $table->string('image_alt_en')->nullable()->after('image_alt_ar');
        });

        Schema::table('portfolio_attachments', function (Blueprint $table) {
            $table->string('alt_ar')->nullable()->after('file_name');
            $table->string('alt_en')->nullable()->after('alt_ar');
        });

        Schema::create('slug_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type', 40)->default('service');
            $table->string('old_slug');
            $table->string('new_slug');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->timestamps();

            $table->unique(['entity_type', 'old_slug']);
            $table->index(['entity_type', 'new_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slug_redirects');

        Schema::table('portfolio_attachments', function (Blueprint $table) {
            $table->dropColumn(['alt_ar', 'alt_en']);
        });

        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn(['image_alt_ar', 'image_alt_en']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['image_alt_ar', 'image_alt_en']);
        });
    }
};
