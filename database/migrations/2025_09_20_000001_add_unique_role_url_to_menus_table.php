<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bersihkan duplikat (role, url) yang mungkin sudah ada sebelum constraint ditambahkan,
        // supaya penambahan unique index tidak gagal karena data lama.
        $duplicates = \DB::table('menus')
            ->select('role', 'url', \DB::raw('MIN(id) as keep_id'))
            ->groupBy('role', 'url')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            \DB::table('menus')
                ->where('role', $dup->role)
                ->where('url', $dup->url)
                ->where('id', '!=', $dup->keep_id)
                ->delete();
        }

        Schema::table('menus', function (Blueprint $table) {
            $table->unique(['role', 'url'], 'menus_role_url_unique');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropUnique('menus_role_url_unique');
        });
    }
};
