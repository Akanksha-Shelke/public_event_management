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
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'registration_start_date')) {
                $table->date('registration_start_date')->nullable()->after('date');
            }
            if (!Schema::hasColumn('events', 'registration_end_date')) {
                $table->date('registration_end_date')->nullable()->after('registration_start_date');
            }
            if (!Schema::hasColumn('events', 'participation_mode')) {
                $table->string('participation_mode')->default('solo')->after('category');
            }
            if (!Schema::hasColumn('events', 'group_limit')) {
                $table->unsignedInteger('group_limit')->nullable()->after('participation_mode');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['registration_start_date', 'registration_end_date', 'participation_mode', 'group_limit']);
        });
    }
};
