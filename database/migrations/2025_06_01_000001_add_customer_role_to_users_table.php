<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL doesn't support adding values to ENUM natively without altering the column
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('customer', 'agent', 'admin') NOT NULL DEFAULT 'customer'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('agent', 'admin') NOT NULL DEFAULT 'agent'");
    }
};
