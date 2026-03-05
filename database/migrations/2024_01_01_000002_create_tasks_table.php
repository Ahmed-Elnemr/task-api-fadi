<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');

            $table->string('title', 255);
            $table->text('description')->nullable();

            //TODO: status stored as int (1=pending,2=in_progress,3=completed) — cast via TaskStatusEnum enum
            $table->unsignedTinyInteger('status')->default(1);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->index('user_id',    'idx_tasks_user_id');
            $table->index('status',     'idx_tasks_status');
            $table->index('created_at', 'idx_tasks_created_at');

            $table->index(['user_id', 'status'],     'idx_tasks_user_status');
            $table->index(['user_id', 'created_at'], 'idx_tasks_user_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
