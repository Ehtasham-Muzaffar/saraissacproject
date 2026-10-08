<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('site_media')) {
            Schema::create('site_media', function (Blueprint $table) {
                $table->id();
                $table->string('filename');
                $table->string('original_name')->nullable();
                $table->string('alt')->nullable();
                $table->string('url');
                $table->string('disk')->default('public');
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('size')->default(0);
                $table->string('folder')->default('products');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'image_path')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('image_path')->nullable()->after('sku');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_media');

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'image_path')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('image_path');
            });
        }
    }
};
