<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magic_links', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            // Set when the link comes from an invitation into a family.
            $table->foreignUuid('invitation_id')->nullable()->constrained()->cascadeOnDelete();
            // Only the SHA-256 hash of the token is stored, never the token itself.
            $table->char('token_hash', 64)->unique();
            $table->string('locale', 5)->nullable();
            $table->timestampTz('expires_at');
            $table->timestampTz('used_at')->nullable();
            $table->timestampTz('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magic_links');
    }
};
