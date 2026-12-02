<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemberNotificationDismissals extends Migration
{
    public function up()
    {
        Schema::create('member_notification_dismissals', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->foreignId('notification_id')->constrained('member_notifications')->cascadeOnDelete();
            $table->primary(['user_id', 'notification_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('member_notification_dismissals');
    }
}
