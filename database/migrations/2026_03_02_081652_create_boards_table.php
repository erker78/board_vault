<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boards', function (Blueprint $table) {
            $table->id();

            // 給 QR 用（唯一）
            $table->uuid('board_uid')->unique()->comment('UUID/流水號，給 QR 用，唯一');

            // 花色 / 艙位（若你有 materials、locations 主檔，可改成 constrained）
            $table->unsignedBigInteger('material_id')->comment('花色');
            $table->unsignedBigInteger('location_id')->comment('艙位');

            // 尺寸：整數毫米
            $table->unsignedInteger('length_mm')->comment('長度_毫米');
            $table->unsignedInteger('width_mm')->comment('寬度_毫米');
            $table->unsignedInteger('thickness_mm')->comment('厚度_毫米');

            // 狀態: in_stock庫存中 / reserved已預訂 / out缺貨 / scrap報廢
            $table->enum('status', ['in_stock', 'reserved', 'out', 'scrap'])
                ->default('in_stock')->comment('狀態: in_stock庫存中 / reserved已預訂 / out缺貨 / scrap報廢');

            // 入庫 / 異動時間
            $table->timestamp('inbound_at')->nullable()->comment('首次入庫時間');
            $table->timestamp('last_moved_at')->nullable()->comment('最近一次異動時間');

            // 備註
            $table->text('note')->nullable()->comment('備註');

            $table->timestamps();

            // 軟刪除（可選：要用就留著，不要就刪掉這行）
            $table->softDeletes();

            // 索引建議
            $table->index(['material_id', 'status']);
            $table->index(['location_id', 'status']);
            $table->index(['length_mm', 'width_mm', 'thickness_mm']);
        });

        DB::statement("ALTER TABLE `boards` COMMENT '每片板材主檔'");

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('boards');
    }
}
