<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Workbench\App\Models\User;

return new class extends Migration
{
    public function up(): void
    {
        $uuid = User::usesUuidKeys();

        // With UUID keys (FILAMENT_RECORD_LOCK_TEST_USER_KEY=uuid) testbench's integer users table is replaced.
        if ($uuid) {
            Schema::dropIfExists('users');
        }

        // `workbench:build` runs Testbench's own users migration first; the tests run only this one.
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->boolean('is_active')->default(true);
            });
        } else {
            Schema::create('users', function (Blueprint $table) use ($uuid): void {
                $uuid ? $table->uuid('id')->primary() : $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->boolean('is_active')->default(true);
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }
};
