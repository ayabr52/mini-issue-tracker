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
        Schema::create('issues', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();
    $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete(); // المُبلّغ
    $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete(); // المُكلّف

    $table->string('title');
    $table->string('code')->unique(); // مثل ISS-001
    $table->enum('status', ['open', 'in_progress', 'closed']);
    $table->enum('priority', ['low', 'medium', 'high']);
    $table->json('due_window')->nullable(); // ال    Value Object

    $table->timestamps();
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
