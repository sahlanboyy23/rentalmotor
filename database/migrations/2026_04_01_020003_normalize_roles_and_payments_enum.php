<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("UPDATE users SET role = 'renter' WHERE role = 'customer'");
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','renter','owner') NOT NULL DEFAULT 'renter'");

        DB::statement("ALTER TABLE payments MODIFY payment_method ENUM('cash','transfer','qris','qr_code') NOT NULL DEFAULT 'cash'");
        DB::statement("ALTER TABLE payments MODIFY status ENUM('unpaid','partial','pending','paid','failed') NOT NULL DEFAULT 'unpaid'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("UPDATE users SET role = 'customer' WHERE role = 'renter'");
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','customer') NOT NULL DEFAULT 'customer'");

        DB::statement("ALTER TABLE payments MODIFY payment_method ENUM('cash','transfer','qris') NOT NULL DEFAULT 'cash'");
        DB::statement("ALTER TABLE payments MODIFY status ENUM('unpaid','partial','paid') NOT NULL DEFAULT 'unpaid'");
    }
};
