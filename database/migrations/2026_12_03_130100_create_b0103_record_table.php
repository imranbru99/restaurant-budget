<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0103_record', function (Blueprint $table) {
            $table->id();
            $table->string('budget_name');
            $table->string('period_label');
            $table->decimal('planned_amt', 12, 2)->default(0);
            $table->text('budget_note')->nullable();
            $table->string('table_code');
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0103_record');
    }
};
