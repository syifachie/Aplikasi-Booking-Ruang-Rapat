<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('bookings', 'rejection_reason')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('rejection_reason', 255)->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('bookings', 'rejection_reason')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('rejection_reason');
            });
        }
    }
};