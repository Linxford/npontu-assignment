// database/migrations/2024_01_01_000003_create_activity_logs_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained();
            $table->enum('previous_status', ['pending', 'done'])->nullable();
            $table->enum('new_status', ['pending', 'done']);
            $table->text('previous_remarks')->nullable();
            $table->text('new_remarks')->nullable();
            $table->string('user_name');
            $table->string('user_email');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('logged_at');
            $table->timestamps();
            
            $table->index(['activity_id', 'logged_at']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};