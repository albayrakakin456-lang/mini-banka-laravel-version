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
        $table->string('iban', 26)->unique();
        $table->string('account_no', 10)->unique();
        $table->decimal('balance', 15, 2)->default(1000);
        $table->string('role')->default('user');
        $table->string('profile_image')->nullable();
    });
  
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
                  $table->dropColumn([
            'iban',
            'account_no',
            'balance',
            'role',
            'profile_image'
        ]);
        });
    }
};
