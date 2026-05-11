<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            if (!Schema::hasColumn('medical_records', 'description')) {
                $table->text('description')->nullable()->after('title');
            }

            if (!Schema::hasColumn('medical_records', 'record_date')) {
                $table->date('record_date')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            if (Schema::hasColumn('medical_records', 'description')) {
                $table->dropColumn('description');
            }

            if (Schema::hasColumn('medical_records', 'record_date')) {
                $table->dropColumn('record_date');
            }
        });
    }
};