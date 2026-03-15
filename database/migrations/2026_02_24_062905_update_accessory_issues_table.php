<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('accessory_issues', function (Blueprint $table) {
            // পুরানো কলাম ড্রপ করুন
            $table->dropColumn(['item', 'division', 'appointment', 'damage', 'new_or_repair']);
            
            // নতুন কলাম যোগ করুন
            $table->foreignId('accessory_id')->nullable()->constrained('accessories')->onDelete('set null');
            $table->foreignId('division_id')->nullable()->constrained('divisions')->onDelete('set null');
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('set null');
            $table->integer('damage_quantity')->default(0);
            $table->enum('status', ['new', 'repair'])->default('new');
        });
    }

    public function down()
    {
        Schema::table('accessory_issues', function (Blueprint $table) {
            // নতুন কলাম ড্রপ করুন
            $table->dropForeign(['accessory_id']);
            $table->dropForeign(['division_id']);
            $table->dropForeign(['appointment_id']);
            $table->dropColumn(['accessory_id', 'division_id', 'appointment_id', 'damage_quantity', 'status']);
            
            // পুরানো কলাম আবার যোগ করুন
            $table->text('item')->nullable();
            $table->text('division')->nullable();
            $table->string('appointment')->nullable();
            $table->text('damage')->nullable();
            $table->text('new_or_repair')->nullable();
        });
    }
};