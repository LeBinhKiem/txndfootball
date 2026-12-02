<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemberNotifications extends Migration
{
    public function up()
    {
        Schema::create('member_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('subject_type', 120);
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('recipient_id')->nullable();
            $table->timestamps();
            $table->unique(['subject_type', 'subject_id']);
            $table->index(['recipient_id', 'id']);
        });

        Schema::create('member_notification_reads', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->foreignId('notification_id')->constrained('member_notifications')->cascadeOnDelete();
            $table->primary(['user_id', 'notification_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('member_notification_reads');
        Schema::dropIfExists('member_notifications');
    }
}
