<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            if (!Schema::hasColumn('pets', 'species')) {
                $table->string('species')->nullable();
            }

            if (!Schema::hasColumn('pets', 'type')) {
                $table->string('type')->nullable();
            }

            if (!Schema::hasColumn('pets', 'breed')) {
                $table->string('breed')->nullable();
            }

            if (!Schema::hasColumn('pets', 'age')) {
                $table->integer('age')->nullable();
            }

            if (!Schema::hasColumn('pets', 'gender')) {
                $table->string('gender')->nullable();
            }

            if (!Schema::hasColumn('pets', 'status')) {
                $table->string('status')->default('available');
            }

            if (!Schema::hasColumn('pets', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('pets', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            if (Schema::hasColumn('pets', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};