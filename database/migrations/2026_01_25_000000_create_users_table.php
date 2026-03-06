<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('user_uid', 20)->unique(); // Example: INV-1001
            $table->string('name', 150);
            $table->string('email', 150)->unique();
            $table->string('password', 255)->nullable();
            $table->string('google_id', 255)->nullable(); // Social Login [cite: 14]
            $table->string('phone', 20)->nullable();
            $table->enum('user_type', ['BUSINESS_OWNER', 'INVESTOR', 'ADVISOR'])->default('BUSINESS_OWNER'); 
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'PENDING'])->default('PENDING');
            $table->string('profile_image', 255)->nullable();
            $table->integer('credits')->default(0); // For locked info [cite: 35]
            $table->rememberToken();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('users'); }
};