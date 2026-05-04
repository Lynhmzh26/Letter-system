<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('letter_submissions', function (Blueprint $table) {
            // Tracks which disk the PDF was saved to: 'local' or 'nas'
            $table->string('storage_disk')->default('local')->after('pdf_original_name');
        });
    }

    public function down(): void
    {
        Schema::table('letter_submissions', function (Blueprint $table) {
            $table->dropColumn('storage_disk');
        });
    }
};
