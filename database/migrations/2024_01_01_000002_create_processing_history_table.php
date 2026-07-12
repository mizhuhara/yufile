<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processing_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('tool_name'); // merge-pdf, compress-image, word-to-pdf, etc.
            $table->string('tool_category'); // pdf, image, office, archive
            $table->string('input_file_name');
            $table->string('output_file_name')->nullable();
            $table->string('output_file_path')->nullable();
            $table->bigInteger('input_file_size')->nullable();
            $table->bigInteger('output_file_size')->nullable();
            $table->string('status'); // success, failed, processing
            $table->text('error_message')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processing_history');
    }
};
