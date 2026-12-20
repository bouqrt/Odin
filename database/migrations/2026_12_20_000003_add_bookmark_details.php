<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('links', function (Blueprint $t) {
            $t->text('description')->nullable();
            $t->boolean('favorite')->default(false);
            $t->index(['user_id', 'favorite']);
        });
        Schema::table('categories', fn (Blueprint $t) => $t->text('description')->nullable());
    }

    public function down(): void
    {
        Schema::table('links', function (Blueprint $t) {
            $t->dropIndex(['user_id', 'favorite']);
            $t->dropColumn(['description', 'favorite']);
        });
        Schema::table('categories', fn (Blueprint $t) => $t->dropColumn('description'));
    }
};
