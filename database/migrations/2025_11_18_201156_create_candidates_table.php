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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id('candidate_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->unsignedBigInteger('election_id');
            $table->unsignedBigInteger('position_id');
            $table->unsignedBigInteger('voter_id');
            $table->timestamps();


            $table->foreign('election_id')
            ->references('election_id')
            ->on('elections')
            ->onDelete('cascade');

            $table->foreign('position_id')
            ->references('position_id')
            ->on('positions')
            ->onDelete('cascade');

            $table->foreign('voter_id')
            ->references('voter_id')
            ->on('students')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
