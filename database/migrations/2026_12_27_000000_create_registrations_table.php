<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('student_id', 50)->unique();
            $table->string('division_first', 40);
            $table->string('division_second', 40);
            $table->string('portfolio_path')->nullable();
            $table->text('motivation');
            $table->string('status', 20)->default('submitted');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
