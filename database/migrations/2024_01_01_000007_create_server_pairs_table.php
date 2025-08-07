<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('server_pairs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dc_server_id')->constrained('servers')->cascadeOnDelete();
            $table->foreignId('dr_server_id')->constrained('servers')->cascadeOnDelete();
            $table->boolean('ports_diff_enabled')->default(false);
            $table->boolean('filescan_diff_enabled')->default(false);
            $table->boolean('services_diff_enabled')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            // Ensure unique DC and DR servers
            $table->unique('dc_server_id');
            $table->unique('dr_server_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_pairs');
    }
};