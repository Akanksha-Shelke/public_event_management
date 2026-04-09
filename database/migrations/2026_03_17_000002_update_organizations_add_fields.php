<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            if (!Schema::hasColumn('organizations', 'org_id')) {
                $table->string('org_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('organizations', 'contact_name')) {
                $table->string('contact_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('organizations', 'contact_email')) {
                $table->string('contact_email')->nullable()->after('contact_name');
            }
        });

        // Backfill org_id with generated codes to satisfy uniqueness
        \App\Models\Organization::query()->chunkById(200, function ($chunk) {
            foreach ($chunk as $org) {
                if (empty($org->org_id)) {
                    $org->update(['org_id' => strtoupper(uniqid('ORG-'))]);
                }
            }
        });

        Schema::table('organizations', function (Blueprint $table) {
            if (!Schema::hasColumn('organizations', 'org_id')) {
                return;
            }
            $table->unique('org_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['org_id', 'contact_name', 'contact_email']);
        });
    }
};
