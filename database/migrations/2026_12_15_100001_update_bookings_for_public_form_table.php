<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'user_id')) {
                $table->foreignId('user_id')->nullable()->change();
            }

            if (! Schema::hasColumn('bookings', 'booking_code')) {
                $table->string('booking_code', 24)->nullable()->unique()->after('id');
            }

            if (! Schema::hasColumn('bookings', 'division_id')) {
                $table->foreignId('division_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('divisions')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('bookings', 'requester_name')) {
                $table->string('requester_name')->nullable()->after('division_id');
            }

            if (! Schema::hasColumn('bookings', 'division_name')) {
                $table->string('division_name')->nullable()->after('requester_name');
            }

            if (! Schema::hasColumn('bookings', 'booking_date')) {
                $table->date('booking_date')->nullable()->after('title');
            }

            if (! Schema::hasColumn('bookings', 'purpose')) {
                $table->string('purpose', 255)->nullable()->after('booking_date');
            }

            if (! Schema::hasColumn('bookings', 'admin_note')) {
                $table->string('admin_note', 255)->nullable()->after('rejection_reason');
            }

            if (! Schema::hasColumn('bookings', 'is_read_by_admin')) {
                $table->boolean('is_read_by_admin')->default(false)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'division_id')) {
                $table->dropConstrainedForeignId('division_id');
            }

            $columnsToDrop = array_values(array_filter([
                'booking_code',
                'requester_name',
                'division_name',
                'booking_date',
                'purpose',
                'admin_note',
                'is_read_by_admin',
            ], fn (string $col) => Schema::hasColumn('bookings', $col)));

            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
