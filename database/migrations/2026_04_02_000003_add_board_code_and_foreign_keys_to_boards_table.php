<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBoardCodeAndForeignKeysToBoardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boards', function (Blueprint $table) {
            $table->string('board_code')
                ->after('id')
                ->unique()
                ->comment('Human readable board code');

            $table->foreign('material_id')->references('id')->on('materials');
            $table->foreign('location_id')->references('id')->on('locations');
            $table->index(['status', 'board_code']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('boards', function (Blueprint $table) {
            $table->dropForeign(['material_id']);
            $table->dropForeign(['location_id']);
            $table->dropIndex(['status', 'board_code']);
            $table->dropColumn('board_code');
        });
    }
}
