<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //TODO:## refresh_token stored as SHA-256 hash for security
            $table->string('refresh_token', 64)->nullable()->unique()->after('remember_token');
            $table->index('refresh_token', 'idx_users_refresh_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_refresh_token');
            $table->dropColumn('refresh_token');
        });
    }
};
