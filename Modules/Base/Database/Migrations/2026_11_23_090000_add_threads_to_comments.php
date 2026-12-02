<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddThreadsToComments extends Migration
{
    public function up()
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->unsignedBigInteger('thread_id')->nullable()->index();
            $table->timestamp('deleted_at')->nullable();
            $table->index(['blog_id', 'thread_id', 'id'], 'comments_article_threads_index');
        });
    }

    public function down()
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex('comments_parent_id_index');
            $table->dropIndex('comments_thread_id_index');
            $table->dropIndex('comments_article_threads_index');
            $table->dropColumn(['parent_id', 'thread_id', 'deleted_at']);
        });
    }
}
