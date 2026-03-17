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
        Schema::table('users', function (Blueprint $table) {
            $table->string('two_factor_action_token')->nullable()->after('two_factor_enabled');
            $table->string('two_factor_action')->nullable()->after('two_factor_action_token'); // 'enable' | 'disable'
            $table->timestamp('two_factor_action_expires_at')->nullable()->after('two_factor_action');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_action_token',
                'two_factor_action',
                'two_factor_action_expires_at',
            ]);
        });
    }
};
