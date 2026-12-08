<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['hotel_id']);

            $table->dropUnique('conversations_customer_id_hotel_id_unique');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->renameColumn('customer_id', 'user_one_id');
            $table->renameColumn('hotel_id', 'user_two_id');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->foreign('user_one_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('user_two_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->unique(['user_one_id', 'user_two_id']);
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['user_one_id']);
            $table->dropForeign(['user_two_id']);
            $table->dropUnique(['user_one_id', 'user_two_id']);
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->renameColumn('user_one_id', 'customer_id');
            $table->renameColumn('user_two_id', 'hotel_id');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->foreign('customer_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('hotel_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->unique(['customer_id', 'hotel_id']);
        });
    }
};
