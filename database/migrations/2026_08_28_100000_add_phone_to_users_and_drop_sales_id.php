<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPhoneToUsersAndDropSalesId extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
        });

        if (Schema::hasColumn('users', 'sales_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['sales_id']);
                $table->dropColumn('sales_id');
            });
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
            $table->unsignedBigInteger('sales_id')->nullable()->after('role');
            $table->foreign('sales_id')->references('id')->on('sales')->nullOnDelete();
        });
    }
}
