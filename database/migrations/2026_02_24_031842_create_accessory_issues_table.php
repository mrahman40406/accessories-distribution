<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('accessory_issues', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no')->unique();
            $table->date('issue_date');
            $table->text('item'); // JSON for multiple items
            $table->text('division'); // JSON for multiple divisions
            $table->string('appointment')->nullable();
            $table->string('name');
            $table->text('quantity'); // JSON for multiple quantities
            $table->text('damage')->nullable(); // JSON for multiple damage values
            $table->text('value')->nullable(); // JSON for multiple values
            $table->text('remarks')->nullable();
            $table->string('new_or_repair')->nullable(); // JSON for multiple status
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accessory_issues');
    }
};