<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'check_in_photo') && ! Schema::hasColumn('attendances', 'photo_in')) {
                $table->renameColumn('check_in_photo', 'photo_in');
            } elseif (! Schema::hasColumn('attendances', 'photo_in')) {
                $table->string('photo_in')->nullable()->after('face_verified');
            }

            if (Schema::hasColumn('attendances', 'check_out_photo') && ! Schema::hasColumn('attendances', 'photo_out')) {
                $table->renameColumn('check_out_photo', 'photo_out');
            } elseif (! Schema::hasColumn('attendances', 'photo_out')) {
                $table->string('photo_out')->nullable()->after('photo_in');
            }

            if (! Schema::hasColumn('attendances', 'attendance_date')) {
                $table->date('attendance_date')->nullable()->after('user_id');
            }
        });

        // Backfill attendance_date untuk baris lama sebelum memasang unique index.
        DB::table('attendances')
            ->whereNull('attendance_date')
            ->whereNotNull('check_in_time')
            ->update(['attendance_date' => DB::raw('DATE(check_in_time)')]);

        Schema::table('attendances', function (Blueprint $table) {
            $table->unique(['user_id', 'attendance_date'], 'attendances_user_date_unique');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendances_user_date_unique');

            if (Schema::hasColumn('attendances', 'attendance_date')) {
                $table->dropColumn('attendance_date');
            }

            if (Schema::hasColumn('attendances', 'photo_in') && ! Schema::hasColumn('attendances', 'check_in_photo')) {
                $table->renameColumn('photo_in', 'check_in_photo');
            }

            if (Schema::hasColumn('attendances', 'photo_out') && ! Schema::hasColumn('attendances', 'check_out_photo')) {
                $table->renameColumn('photo_out', 'check_out_photo');
            }
        });
    }
};
