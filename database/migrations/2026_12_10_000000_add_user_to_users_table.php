<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'user')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('user')->nullable()->unique()->after('name');
        });

        DB::table('users')->orderBy('id')->each(function ($u) {
            $value = $u->username ?: ($u->name ?: $u->email);
            DB::table('users')->where('id', $u->id)->update(['user' => $value]);
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'user')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['user']);
                $table->dropColumn('user');
            });
        }
    }
};
