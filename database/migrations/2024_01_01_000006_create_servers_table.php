<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('servers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_application_id')->constrained('client_applications')->cascadeOnDelete();

            $table->string('hostname');
            $table->string('ip_address');
            $table->enum('role', ['DC', 'DR', 'STANDALONE'])->default('STANDALONE');
            $table->foreignId('app_type_id')->constrained();
            $table->text('comment')->nullable();
            $table->string('owner_name');
            $table->string('owner_mobile');
            $table->string('owner_email');
            $table->foreignId('server_type_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['client_id', 'hostname']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servers');
    }
};
