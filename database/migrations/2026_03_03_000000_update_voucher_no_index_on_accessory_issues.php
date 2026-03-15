<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('accessory_issues', function (Blueprint $table) {
            // Allow the same voucher number to be used for multiple items
            $table->dropUnique('accessory_issues_voucher_no_unique');
        });
    }

    public function down()
    {
        Schema::table('accessory_issues', function (Blueprint $table) {
            $table->unique('voucher_no', 'accessory_issues_voucher_no_unique');
        });
    }
};

