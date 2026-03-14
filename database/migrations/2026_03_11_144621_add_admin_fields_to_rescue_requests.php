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
    Schema::table('rescue_requests', function (Blueprint $table) {

        $table->string('severity')->nullable(); 
        // nghiêm trọng / nguy hiểm / đặc biệt nghiêm trọng

        $table->boolean('approved')->default(false);
        // admin duyệt hay chưa

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rescue_requests', function (Blueprint $table) {
            //
        });
    }
};
