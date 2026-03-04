<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rosters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('guard_id')->constrained('guards')->onDelete('cascade');
            $table->foreignId('site_id')->constrained('sites')->onDelete('cascade');
            $table->foreignId('shift_id')->constrained('shifts')->onDelete('cascade');
            $table->date('date');
            $table->enum('status', ['scheduled', 'cancelled'])->default('scheduled');
            $table->timestamps();

            $table->unique(['guard_id', 'site_id', 'shift_id', 'date'], 'roster_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rosters');
    }
};
