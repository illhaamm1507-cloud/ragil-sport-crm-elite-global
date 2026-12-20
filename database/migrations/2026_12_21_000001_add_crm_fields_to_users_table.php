<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable()->after('password');
            $table->text('address')->nullable()->after('phone');
            $table->enum('role', ['pelanggan', 'admin', 'owner'])->default('pelanggan')->after('address');
            $table->string('level_member', 30)->default('Bronze')->after('role');
            $table->unsignedInteger('points')->default(0)->after('level_member');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'role', 'level_member', 'points']);
        });
    }
};
