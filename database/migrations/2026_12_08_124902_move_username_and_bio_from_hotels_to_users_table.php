<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->text('bio')->nullable()->after('avatar');
        });

        $hotels = DB::table('hotels')->select('user_id', 'username', 'bio')->get();

        foreach ($hotels as $hotel) {
            DB::table('users')
                ->where('id', $hotel->user_id)
                ->update([
                    'username' => $hotel->username,
                    'bio' => $hotel->bio,
                ]);
        }

        Schema::table('hotels', function (Blueprint $table) {
            $table->dropUnique('hotels_username_unique');

            $table->dropColumn(['username', 'bio']);
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('username')->after('user_id');
            $table->text('bio')->nullable()->after('star_rating');
        });

        $users = DB::table('users')
            ->whereNotNull('username')
            ->select('id', 'username', 'bio')
            ->get();

        foreach ($users as $user) {
            DB::table('hotels')
                ->where('user_id', $user->id)
                ->update([
                    'username' => $user->username,
                    'bio' => $user->bio,
                ]);
        }

        Schema::table('hotels', function (Blueprint $table) {
            $table->unique('username');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'bio']);
        });
    }
};
