<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaterialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();

            // 唯一代碼（例如 M001）
            $table->string('code')->unique()->comment('唯一代碼');

            // 花色名稱
            $table->string('name')->comment('花色名稱');

            // 品牌（可為空）
            $table->string('brand')->nullable()->comment('品牌');

            // 備註
            $table->text('note')->nullable()->comment('備註');

            $table->timestamps();

            // 索引
            $table->index('name');
        });

        DB::statement("ALTER TABLE `boards` COMMENT '花色/品項主檔'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('materials');
    }
}
