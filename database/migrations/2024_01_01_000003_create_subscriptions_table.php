<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan'); // free, pro, enterprise
            $table->string('status'); // active, inactive, cancelled, expired
            $table->bigInteger('storage_limit')->default(1073741824); // 1GB in bytes
            $table->bigInteger('max_file_size')->default(52428800); // 50MB
            $table->boolean('daily_processing_limit')->default(10);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
