<?php

use App\Models\Admin;
use App\Models\Coordinator;
use App\Models\Event;
use App\Models\Organization;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coordinators', function (Blueprint $table) {
            if (!Schema::hasColumn('coordinators', 'organization_id')) {
                $table->foreignId('organization_id')->nullable()->after('coordinator_name')->constrained('organizations')->nullOnDelete();
            }
        });

        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'organization_id')) {
                $table->foreignId('organization_id')->nullable()->after('category')->constrained('organizations')->nullOnDelete();
            }
        });

        Coordinator::query()->whereNull('organization_id')->each(function (Coordinator $coordinator) {
            $organization = Organization::query()
                ->where('name', $coordinator->organization_name)
                ->first();

            if ($organization) {
                $coordinator->update([
                    'organization_id' => $organization->id,
                    'organization_reference' => $organization->org_id ?? $coordinator->organization_reference,
                ]);
            }
        });

        Event::query()->whereNull('organization_id')->each(function (Event $event) {
            $admin = Admin::find($event->admin_id);

            if (! $admin) {
                return;
            }

            $organization = Organization::query()
                ->where('admin_id', $admin->id)
                ->where('name', $admin->organization_name)
                ->first();

            if ($organization) {
                $event->update(['organization_id' => $organization->id]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'organization_id')) {
                $table->dropConstrainedForeignId('organization_id');
            }
        });

        Schema::table('coordinators', function (Blueprint $table) {
            if (Schema::hasColumn('coordinators', 'organization_id')) {
                $table->dropConstrainedForeignId('organization_id');
            }
        });
    }
};
