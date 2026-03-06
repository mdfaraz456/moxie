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
        Schema::table('users', function (Blueprint $table) {
            // Change user_type to string to accommodate CRM roles
            $table->string('user_type', 50)->default('SALES')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['BUSINESS_OWNER', 'INVESTOR', 'ADVISOR'])->default('BUSINESS_OWNER')->change();
        });
    }
};
