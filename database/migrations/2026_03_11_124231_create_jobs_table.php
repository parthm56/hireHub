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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete()->index();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete()->index();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longString('description')->nullable();
            $table->enum('type',['full-time', 'part-time', 'remote', 'contract'])->default('full-time');
            $table->enum('status',['draft','active','expired'])->default('draft')->index();
            $table->unsignedInteger('salary_min')->nullable();
            $table->unsignedInteger('salary_max')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->softDeletes();  // Adds deleted_at column automatically
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
