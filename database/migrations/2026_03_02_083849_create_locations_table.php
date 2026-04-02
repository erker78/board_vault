<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();

            // 唯一代碼（例如 A01、B-02）
            $table->string('code')->unique()->comment('唯一代碼');

            // 顯示名稱
            $table->string('name')->comment('顯示名稱');

            // 備註
            $table->text('note')->nullable()->comment('備註');

            // 是否啟用
            $table->boolean('is_active')->default(true)->comment('是否啟用');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('locations');
    }
}
