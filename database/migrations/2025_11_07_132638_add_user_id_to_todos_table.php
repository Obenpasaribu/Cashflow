<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up()
{
    Schema::table('todos', function (Blueprint $table) {
        if (!Schema::hasColumn('todos', 'user_id')) {
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        }
    });
}

public function down()
{
    Schema::table('todos', function (Blueprint $table) {
        $table->dropColumn('user_id');
    });
}


};
