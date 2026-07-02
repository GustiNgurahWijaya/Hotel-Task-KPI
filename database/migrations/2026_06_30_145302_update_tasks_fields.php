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
        Schema::table('daily_tasks', function (Blueprint $table) {
            $table->string('location')->nullable();      // Dimana dikerjakan (untuk activity)
            $table->date('planned_date')->nullable();    // Kapan rencana dikerjakan (untuk action plan)
            $table->date('completion_date')->nullable(); // Kapan target selesai (untuk action plan)
            $table->string('checked_by')->nullable();    // Siapa yang checklist
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
