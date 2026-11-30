<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('document', function (Blueprint $table) {
            $table->id();

            $table->uuid('document_code')->unique();
            $table->string('document_type', 50);
            $table->string('document_name');

            $table->string('document_number')->nullable();

            $table->foreignId('owner_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('file_name');
            $table->text('file_path');
            $table->string('disk', 50)->default('private_documents');

            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');

            $table->char('checksum', 64)->nullable();

            $table->json('document_data')->nullable();

            $table->string('status', 30)->default('finalized');

            $table->timestamp('created_at')->useCurrent();

            $table->index(['document_type', 'created_at']);
            $table->index(['owner_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document');
    }
};
