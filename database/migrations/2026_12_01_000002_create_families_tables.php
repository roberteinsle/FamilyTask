<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // UUIDs and updated_at/deleted_at on everything a client syncs offline.
        Schema::create('families', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 100);
            $table->timestampsTz();
        });

        Schema::create('members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('family_id')->constrained()->cascadeOnDelete();
            // Members without an account (e.g. small children) have no user.
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('name', 50);
            $table->string('role', 10); // parent | child
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['family_id', 'updated_at']);
        });

        Schema::create('invitations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('family_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('member_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('invited_by_id')->nullable()->constrained('members')->nullOnDelete();
            $table->string('email');
            // Only the SHA-256 hash of the token is stored, never the token itself.
            $table->char('token_hash', 64)->unique();
            $table->timestampTz('expires_at');
            $table->timestampTz('accepted_at')->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
        Schema::dropIfExists('members');
        Schema::dropIfExists('families');
    }
};
