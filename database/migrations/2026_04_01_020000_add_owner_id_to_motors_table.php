<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('motors', 'owner_id')) {
            Schema::table('motors', function (Blueprint $table) {
                $table->foreignId('owner_id')->nullable()->after('id');
            });
        }

        // Map old statuses to new naming before enum alteration.
        DB::statement("UPDATE motors SET status = 'rented' WHERE status = 'booked'");
        DB::statement("UPDATE motors SET status = 'maintenance' WHERE status = 'service'");

        // Keep old and new statuses to stay compatible with legacy and role-based flows.
        DB::statement("ALTER TABLE motors MODIFY status ENUM('available','booked','service','rented','maintenance','pending','rejected') NOT NULL DEFAULT 'available'");

        try {
            Schema::table('motors', function (Blueprint $table) {
                $table->foreign('owner_id')->references('id')->on('users')->nullOnDelete();
            });
        } catch (\Throwable $e) {
            // Foreign key likely already exists; skip.
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        try {
            DB::statement('ALTER TABLE motors DROP FOREIGN KEY motors_owner_id_foreign');
        } catch (\Throwable $e) {
            // Ignore if FK does not exist.
        }

        if (Schema::hasColumn('motors', 'owner_id')) {
            Schema::table('motors', function (Blueprint $table) {
                $table->dropColumn('owner_id');
            });
        }
    }
};
