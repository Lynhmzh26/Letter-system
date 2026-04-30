<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique(); // e.g. LTR-2024-0001
            $table->foreignId('submitted_by')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('letter_type'); // permission, request, complaint, other
            $table->string('pdf_path');
            $table->string('pdf_original_name');
            $table->enum('status', [
                'pending',
                'under_review',
                'approved',
                'declined',
                'completed'
            ])->default('pending');
            $table->tinyInteger('priority')->default(2); // 1=High 2=Normal 3=Low
            $table->date('requested_date')->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_submissions');
    }
};
