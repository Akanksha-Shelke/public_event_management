<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE events MODIFY type VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE events MODIFY category VARCHAR(255) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("UPDATE events SET type = CASE WHEN LOWER(type) IN ('public', 'school') THEN LOWER(type) ELSE 'public' END");
        DB::statement("UPDATE events SET category = CASE WHEN LOWER(category) IN ('solo', 'group') THEN LOWER(category) ELSE 'solo' END");
        DB::statement("ALTER TABLE events MODIFY type ENUM('public', 'school') NOT NULL");
        DB::statement("ALTER TABLE events MODIFY category ENUM('solo', 'group') NOT NULL");
    }
};