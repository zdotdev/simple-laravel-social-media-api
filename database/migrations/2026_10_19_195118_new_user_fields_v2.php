<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('(UUID())'));
            $table->string('first_name')->nullable(false)->after('id');
            $table->string('last_name')->nullable(false)->after('first_name');
            $table->string('mobile_number')->nullable()->after('last_name');
            $table->string('email')->nullable(false)->unique()->after('mobile_number');
            $table->string('username')->nullable(false)->unique()->after('email');
            $table->string('password')->nullable(false)->after('username');
            $table->string('refresh_token')->nullable()->after('password');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
