<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
           $table->string('studentNumber', 20)->unique();
            $table->string('lname', 150);
            $table->string('fname', 150);
            $table->string('mi', 2)->nullable();              // middle initial optional
            $table->string('email', 150)->nullable();         // email optional
            $table->string('contactNumber', 20)->nullable();  // contact optional
            $table->foreignId('section_id')->constrained()->onDelete('cascade');
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
