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
        }


        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
