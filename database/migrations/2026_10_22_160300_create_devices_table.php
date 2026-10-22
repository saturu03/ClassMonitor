<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('name', 120);
            $table->string('hostname', 160)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['pending', 'approved', 'disabled'])->default('pending');
            $table->string('token_prefix', 16)->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->string('agent_version', 32)->nullable();
            $table->string('os_version', 120)->nullable();
            $table->json('os_info')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['classroom_id', 'status']);
            $table->index(['status', 'last_seen_at']);
            $table->index('token_prefix');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
