<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'reminded_at_48h')) {
                $table->timestamp('reminded_at_48h')->nullable();
            }
            if (!Schema::hasColumn('tasks', 'reminded_at_7d')) {
                $table->timestamp('reminded_at_7d')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'reminded_at_48h')) {
                $table->dropColumn('reminded_at_48h');
            }
            if (Schema::hasColumn('tasks', 'reminded_at_7d')) {
                $table->dropColumn('reminded_at_7d');
            }
        });
    }
};