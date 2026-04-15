<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('category_items', function (Blueprint $table) {
            $table->string('kode', 8)->after('id')->unique();
        });
    }

    public function down()
    {
        Schema::table('category_items', function (Blueprint $table) {
            $table->dropColumn('kode');
        });
    }
};
