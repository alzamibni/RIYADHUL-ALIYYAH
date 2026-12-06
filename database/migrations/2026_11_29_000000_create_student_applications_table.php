<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_applications', function (Blueprint $table) {
            $table->id();
            $table->string('student_name', 120);
            $table->date('birth_date');
            $table->char('gender', 1);
            $table->string('guardian_name', 120);
            $table->string('guardian_phone', 30);
            $table->string('previous_school', 160);
            $table->text('address');
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('received');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_applications');
    }
};
