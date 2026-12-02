<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInteractionsToComments extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->string('attachment')->nullable();
            $table->string('sticker', 24)->nullable();
        });

        Schema::create('comment_reactions', function (Blueprint $table) {
            $table->unsignedBigInteger('comment_id');
            $table->unsignedBigInteger('user_id');
            $table->string('reaction', 16);
            $table->primary(['comment_id', 'user_id']);
            $table->foreign('comment_id')->references('id')->on('comments')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comment_reactions');

        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn(['attachment', 'sticker']);
        });
    }
}
