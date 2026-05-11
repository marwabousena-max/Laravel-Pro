<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            if (Schema::hasColumn('medical_records', 'created_by')) {
                try {
                    $table->dropForeign(['created_by']);
                } catch (\Throwable $e) {
                    //
                }

                $table->dropColumn('created_by');
            }

            if (Schema::hasColumn('medical_records', 'notes')) {
                $table->dropColumn('notes');
            }

            if (Schema::hasColumn('medical_records', 'attachment')) {
                $table->dropColumn('attachment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            if (!Schema::hasColumn('medical_records', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('pet_id');
            }

            if (!Schema::hasColumn('medical_records', 'notes')) {
                $table->text('notes')->nullable()->after('description');
            }

            if (!Schema::hasColumn('medical_records', 'attachment')) {
                $table->string('attachment')->nullable()->after('record_date');
            }
        });
    }
};