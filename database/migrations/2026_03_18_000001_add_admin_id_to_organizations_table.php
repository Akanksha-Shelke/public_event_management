<?php

use App\Models\Admin;
use App\Models\Organization;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            if (!Schema::hasColumn('organizations', 'admin_id')) {
                $table->foreignId('admin_id')->nullable()->after('id')->constrained('admins')->nullOnDelete();
            }
        });

        Organization::query()->whereNull('admin_id')->each(function (Organization $organization) {
            $adminId = Admin::query()
                ->where('organization_name', $organization->name)
                ->value('id');

            if ($adminId) {
                $organization->update(['admin_id' => $adminId]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            if (Schema::hasColumn('organizations', 'admin_id')) {
                $table->dropConstrainedForeignId('admin_id');
            }
        });
    }
};
