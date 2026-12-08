<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('post_views', function (Blueprint $table) {
            $table->foreignId('post_id')
                ->after('id')
                ->constrained('posts')
                ->cascadeOnDelete();

            $table->string('session_id', 100)->after('post_id');

            $table->date('viewed_on')->after('session_id');

            $table->unique(
                ['post_id', 'session_id', 'viewed_on'],
                'post_views_unique_visit'
            );

            $table->index('viewed_on');
        });
    }

    public function down(): void
    {
        Schema::table('post_views', function (Blueprint $table) {
            $table->dropUnique('post_views_unique_visit');
            $table->dropIndex('post_views_viewed_on_index');
            $table->dropConstrainedForeignId('post_id');
            $table->dropColumn(['session_id', 'viewed_on']);
        });
    }
};