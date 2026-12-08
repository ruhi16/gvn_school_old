<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMyclassSectionIdToExam06ClassSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('exam06_class_subjects', function (Blueprint $table) {
            if (!Schema::hasColumn('exam06_class_subjects', 'myclass_section_id')) {
                $table->unsignedBigInteger('myclass_section_id')->nullable()->after('myclass_id');
                $table->foreign('myclass_section_id')->references('id')->on('myclass_sections')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exam06_class_subjects', function (Blueprint $table) {
            if (Schema::hasColumn('exam06_class_subjects', 'myclass_section_id')) {
                $table->dropForeign(['myclass_section_id']);
                $table->dropColumn('myclass_section_id');
            }
        });
    }
}
