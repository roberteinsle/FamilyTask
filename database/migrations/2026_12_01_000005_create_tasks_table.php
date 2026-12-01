<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // UUID chosen by the client (offline), updated_at/deleted_at for sync.
        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('family_id')->constrained()->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('notes')->nullable();
            $table->foreignUuid('assignee_id')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignUuid('created_by_id')->nullable()->constrained('members')->nullOnDelete();
            $table->date('due_on')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->foreignUuid('completed_by_id')->nullable()->constrained('members')->nullOnDelete();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['family_id', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
