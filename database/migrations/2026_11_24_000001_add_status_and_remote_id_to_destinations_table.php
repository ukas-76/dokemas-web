<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            if (!Schema::hasColumn('destinations', 'status')) {
                $table->string('status')->default('pending')->after('is_featured');
            }
            if (!Schema::hasColumn('destinations', 'remote_destination_id')) {
                $table->unsignedBigInteger('remote_destination_id')->nullable()->after('status');
            }
        });

        // Set status 'published' untuk destinasi publik bawaan yang sudah ada
        DB::table('destinations')
            ->whereNull('user_id')
            ->orWhere('badge_label', '!=', 'Mitra Baru')
            ->update(['status' => 'published']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            if (Schema::hasColumn('destinations', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('destinations', 'remote_destination_id')) {
                $table->dropColumn('remote_destination_id');
            }
        });
    }
};
