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
    Schema::table('teachers', function (Blueprint $table) {

        $table->string('last_name')->nullable();
        $table->date('dob')->nullable();
        $table->string('qualification')->nullable();
        $table->string('experience')->nullable();
        $table->text('address')->nullable();
        $table->string('photo')->nullable();
        $table->string('document')->nullable();

    });
}

public function down(): void
{
    Schema::table('teachers', function (Blueprint $table) {

       //

    });
}
};
