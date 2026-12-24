<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddTeknisiRoleToUsersTable extends Migration
{
    public function up()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('administrator', 'staff', 'teknisi', 'viewer') NOT NULL DEFAULT 'viewer'");
        }
    }

    public function down()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('users')->where('role', 'teknisi')->update(['role' => 'viewer']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('administrator', 'staff', 'viewer') NOT NULL DEFAULT 'viewer'");
        }
    }
}
