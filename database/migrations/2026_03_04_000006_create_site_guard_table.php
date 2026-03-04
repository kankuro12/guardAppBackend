<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_guard', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('site_id')->constrained('sites')->onDelete('cascade');
            $table->foreignId('guard_id')->constrained('guards')->onDelete('cascade');
            $table->date('assigned_date')->nullable();
            $table->timestamps();

            $table->unique(['site_id', 'guard_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_guard');
    }
};
