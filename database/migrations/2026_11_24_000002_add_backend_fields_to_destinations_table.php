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
        Schema::table('destinations', function (Blueprint $table) {
            if (!Schema::hasColumn('destinations', 'access_directions')) {
                $table->text('access_directions')->nullable()->after('address_full');
            }
            if (!Schema::hasColumn('destinations', 'maps_url')) {
                $table->string('maps_url', 500)->nullable()->after('access_directions');
            }
            if (!Schema::hasColumn('destinations', 'is_24_hours')) {
                $table->boolean('is_24_hours')->default(false)->after('open_hours');
            }
            if (!Schema::hasColumn('destinations', 'phone')) {
                $table->string('phone', 50)->nullable()->after('is_24_hours');
            }
            if (!Schema::hasColumn('destinations', 'cs_phone')) {
                $table->string('cs_phone', 50)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('destinations', 'npwp')) {
                $table->string('npwp', 50)->nullable()->after('cs_phone');
            }
            if (!Schema::hasColumn('destinations', 'environmental_permit')) {
                $table->string('environmental_permit', 150)->nullable()->after('npwp');
            }
            if (!Schema::hasColumn('destinations', 'land_status')) {
                $table->string('land_status', 150)->nullable()->after('environmental_permit');
            }
            if (!Schema::hasColumn('destinations', 'file_supporting')) {
                $table->string('file_supporting', 255)->nullable()->after('land_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn([
                'access_directions',
                'maps_url',
                'is_24_hours',
                'phone',
                'cs_phone',
                'npwp',
                'environmental_permit',
                'land_status',
                'file_supporting',
            ]);
        });
    }
};
