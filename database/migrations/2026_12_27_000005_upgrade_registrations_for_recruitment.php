<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('full_name', 120)->nullable();
            $table->string('nim_or_id', 50)->nullable()->unique();
            $table->foreignId('division_first_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->foreignId('division_second_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->string('cv_path')->nullable();
            $table->text('notes')->nullable();
            $table->text('stage_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
        });

        DB::table('registrations')->update([
            'full_name' => DB::raw('name'),
            'nim_or_id' => DB::raw('student_id'),
            'cv_path' => DB::raw('portfolio_path'),
            'notes' => DB::raw('motivation'),
        ]);

        DB::table('registrations')
            ->where('status', 'submitted')
            ->update(['status' => 'pending']);

        Schema::table('registrations', function (Blueprint $table) {
            $table->string('status', 20)->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('status', 20)->default('submitted')->change();
            $table->dropConstrainedForeignId('division_first_id');
            $table->dropConstrainedForeignId('division_second_id');
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropUnique(['nim_or_id']);
            $table->dropColumn([
                'full_name',
                'nim_or_id',
                'cv_path',
                'notes',
                'stage_note',
                'reviewed_at',
            ]);
        });
    }
};
