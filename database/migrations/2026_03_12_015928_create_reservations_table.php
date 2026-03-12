php artisan make:migration add_approval_columns_to_reservations_table --table=reservations<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('approval_manager')->nullable();
            $table->string('approval_admin')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('approval_manager');
            $table->dropColumn('approval_admin');
        });
    }
};