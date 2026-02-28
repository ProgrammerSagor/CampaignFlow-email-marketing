<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('email_logs', function (Blueprint $table) {
            $table->enum('status', ['pending', 'sent', 'failed'])
                ->default('sent')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('email_logs', function (Blueprint $table) {
            $table->enum('status', ['pending', 'sent', 'failed'])
                ->default('pending')
                ->change();
        });
    }
};
