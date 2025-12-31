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
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained();
            $table->string('title'); // bug / improvement
            $table->string('description'); // bug / improvement
            $table->string('type'); // bug / improvement
            $table->string('status'); // open / progress / done
            $table->integer('priority');
            $table->foreignId('assignee_id')->constrained('users');
            $table->integer('working_hours')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
