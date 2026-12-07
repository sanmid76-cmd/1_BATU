<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoleFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('member')->after('password');
            $table->string('jabatan')->nullable()->after('role');
            $table->string('phone', 30)->nullable()->after('jabatan');
            $table->boolean('is_active')->default(true)->after('phone');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'jabatan', 'phone', 'is_active']);
        });
    }
}
