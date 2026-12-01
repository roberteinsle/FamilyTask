<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Sign-in is passwordless (magic link, passkey).
            $table->string('name')->nullable()->change();
            $table->dropColumn('password');

            // Standard: store times in UTC as timestamptz.
            $table->timestampTz('email_verified_at')->nullable()->change();
            $table->timestampTz('created_at')->nullable()->change();
            $table->timestampTz('updated_at')->nullable()->change();

            $table->boolean('is_admin')->default(false);
            $table->string('locale', 5)->nullable();
            $table->timestampTz('last_login_at')->nullable();
            $table->timestampTz('passkey_prompt_dismissed_at')->nullable();
        });

        Schema::dropIfExists('password_reset_tokens');
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_admin', 'locale', 'last_login_at', 'passkey_prompt_dismissed_at']);
            $table->string('password')->nullable();
        });
    }
};
