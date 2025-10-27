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
    Schema::table('students', function (Blueprint $table) {
        $table->dropUnique(['studentNumber']); // drop old unique constraint
        $table->dropColumn('studentNumber');   // drop column
    });

    Schema::table('students', function (Blueprint $table) {
        $table->string('studentNumber', 20)->unique();
    });
}

public function down(): void
{
    Schema::table('students', function (Blueprint $table) {
        $table->dropUnique(['studentNumber']);
        $table->dropColumn('studentNumber');
    });

    Schema::table('students', function (Blueprint $table) {
        $table->string('studentNumber', 9)->unique();
    });
}

};
