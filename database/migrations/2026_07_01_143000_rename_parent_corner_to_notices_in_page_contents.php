<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('page_contents')
            ->where('page_key', 'parent-corner')
            ->update(['page_key' => 'notices']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('page_contents')
            ->where('page_key', 'notices')
            ->update(['page_key' => 'parent-corner']);
    }
};
