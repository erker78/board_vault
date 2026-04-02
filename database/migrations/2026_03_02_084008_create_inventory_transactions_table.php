<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();

            // 交易唯一識別（避免重送、API重複）
            $table->uuid('tx_uid')->unique()->comment('交易唯一識別');

            // 對應哪一片板材
            $table->foreignId('board_id')
                ->constrained()
                ->cascadeOnDelete()->comment('對應哪一片板材');

            // 動作類型 IN進/OUT出/MOVE移動/ADJUST調整/SCRAP報廢
            $table->enum('action', [
                'IN',
                'OUT',
                'MOVE',
                'ADJUST',
                'SCRAP'
            ])->comment('動作類型:IN進/OUT出/MOVE移動/ADJUST調整/SCRAP報廢');

            // 移庫用（nullable）
            $table->foreignId('from_location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete()->comment('移庫用:from');

            $table->foreignId('to_location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete()->comment('移庫用:to');

            // 實際發生時間
            $table->timestamp('occurred_at')->comment('實際發生時間');

            // 操作人
            $table->foreignId('operator_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()->comment('操作人');

            // 來源: manual手冊/qrcode二維碼/import導入/api
            $table->enum('source', [
                'manual',
                'qrcode',
                'import',
                'api'
            ])->default('manual')->comment('來源: manual手冊/qrcode二維碼/import導入/api');

            // 備註 / 單號 / 客戶
            $table->text('remark')->nullable()->comment('備註');

            $table->timestamps();

            // ===== 索引 =====
            $table->index(['board_id', 'occurred_at']);
            $table->index(['action', 'occurred_at']);
            $table->index(['operator_user_id', 'occurred_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_transactions');
    }
}
