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
    Schema::table('resumes', function (Blueprint $table) {

        $table->string('father_occupation')->nullable()->after('father_spouse_name');

        $table->string('mother_occupation')->nullable();

        $table->string('spouse_occupation')->nullable();

        $table->string('child1_occupation')->nullable();

        $table->string('child2_occupation')->nullable();

    });
}

public function down(): void
{
    Schema::table('resumes', function (Blueprint $table) {

        $table->dropColumn([
            'father_occupation',
            'mother_occupation',
            'spouse_occupation',
            'child1_occupation',
            'child2_occupation',
        ]);

    });
}
};
