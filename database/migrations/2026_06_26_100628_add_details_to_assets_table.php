<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('location')->nullable()->after('category');
            $table->integer('qty')->default(1)->after('location');
            $table->string('remark')->nullable()->after('qty');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['location', 'qty', 'remark']);
        });
    }
};