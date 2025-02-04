<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('grades', function (Blueprint $table) {
           // $table->renameColumn('name', 'student_name'); // Mengganti nama kolom 'name' menjadi 'student_name'
          //  $table->renameColumn('grade', 'grade_value'); // Mengganti nama kolom 'grade' menjadi 'grade_value'
        });
    }

    public function down()
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->renameColumn('student_name', 'name'); // Mengembalikan nama kolom 'student_name' menjadi 'name'
            $table->renameColumn('grade_value', 'grade'); // Mengembalikan nama kolom 'grade_value' menjadi 'grade'
        });
    }
};
