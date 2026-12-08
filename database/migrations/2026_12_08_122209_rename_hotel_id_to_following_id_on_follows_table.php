<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('follows', function (Blueprint $table) {
            $table->dropForeign(['follower_id']);
            $table->dropForeign(['hotel_id']);

            $table->dropUnique('follows_follower_id_hotel_id_unique');
        });

        Schema::table('follows', function (Blueprint $table) {
            $table->renameColumn('hotel_id', 'following_id');
        });

        Schema::table('follows', function (Blueprint $table) {
            $table->foreign('follower_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('following_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->unique(['follower_id', 'following_id']);
        });
    }

    public function down(): void
    {
        Schema::table('follows', function (Blueprint $table) {
            $table->dropForeign(['follower_id']);
            $table->dropForeign(['following_id']);
            $table->dropUnique(['follower_id', 'following_id']);
        });

        Schema::table('follows', function (Blueprint $table) {
            $table->renameColumn('following_id', 'hotel_id');
        });

        Schema::table('follows', function (Blueprint $table) {
            $table->foreign('follower_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('hotel_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->unique(['follower_id', 'hotel_id']);
        });
    }
};
