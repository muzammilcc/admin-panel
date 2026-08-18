<?php

namespace Database\Seeders;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (Schema::hasTable('users')) {
            if (!Schema::hasColumn('users', 'login_alert')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->enum('login_alert', [0, 1])->nullable()->default('0');
                });
            }
            if (!Schema::hasColumn('users', 'email')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('email', 255)->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'email_gd')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('email_gd', 255)->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'backup_schedule')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->json('backup_schedule')->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'email_forgot_pass')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('email_forgot_pass', 255)->nullable();
                });
            }
            // if (!Schema::hasColumn('users', 'CredFlow')) {
            //     Schema::table('users', function (Blueprint $table) {
            //         $table->enum('CredFlow', [0, 1])->nullable()->default('0');
            //     });
            // }
        \App\Models\User::updateOrCreate(
            ['user_name' => 'admin'],
            [
                'name' => 'Local Admin',
                'sugam_user_id' => 'local-admin-001',
                'user_name' => 'admin',
                'password' => \Illuminate\Support\Facades\Hash::make('admin@123'),
                'sugam_url' => 'http://localhost',
                'token' => 'local-test-token-12345',
                'user_data' => [
                    'id' => 'local-admin-001',
                    'name' => 'Local Admin',
                    'user_name' => 'admin',
                    'account_id' => 'local-account-001',
                    'account_name' => 'Local Test Account',
                    'sugam_url' => 'http://localhost',
                    'toc_server_ip_c' => '127.0.0.1',
                    'toc_gateway_server_ip_c' => '127.0.0.1',
                    'start_date' => '2024-01-01',
                    'end_date' => '2030-12-31',
                ],
            ]
        );
    }
}
