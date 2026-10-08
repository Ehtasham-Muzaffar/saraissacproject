<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_media') && !Schema::hasColumn('site_media', 'alt')) {
            Schema::table('site_media', function (Blueprint $table) {
                $table->string('alt')->nullable()->after('original_name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_media') && Schema::hasColumn('site_media', 'alt')) {
            Schema::table('site_media', function (Blueprint $table) {
                $table->dropColumn('alt');
            });
        }
    }
};
