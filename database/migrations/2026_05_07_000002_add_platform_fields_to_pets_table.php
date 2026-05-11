<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->string('status')->default('available');
            $table->foreignId('shelter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('adopted_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropForeign(['shelter_id']);
            $table->dropColumn(['status', 'shelter_id', 'adopted_at']);
            $table->dropSoftDeletes();
        });
    }
};
