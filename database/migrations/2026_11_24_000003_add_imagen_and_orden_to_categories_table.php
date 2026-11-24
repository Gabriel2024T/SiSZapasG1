<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('imagen')->nullable()->after('descripcion');
            $table->unsignedInteger('orden')->default(1)->after('imagen');
        });

        $ids = DB::table('categories')->orderBy('id')->pluck('id');
        foreach ($ids as $index => $id) {
            DB::table('categories')
                ->where('id', $id)
                ->update(['orden' => $index + 1]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['imagen', 'orden']);
        });
    }
};
