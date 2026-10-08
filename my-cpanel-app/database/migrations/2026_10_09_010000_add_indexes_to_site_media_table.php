<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_media')) {
            Schema::table('site_media', function (Blueprint $table) {
                $table->index('created_at');
                $table->index('folder');
                $table->index('filename');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_media')) {
            Schema::table('site_media', function (Blueprint $table) {
                $table->dropIndex(['created_at']);
                $table->dropIndex(['folder']);
                $table->dropIndex(['filename']);
            });
        }
    }
};
