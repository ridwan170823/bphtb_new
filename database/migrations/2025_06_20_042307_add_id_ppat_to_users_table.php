<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up()
    {
        if (! Schema::hasColumn('users', 'id_ppat')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('id_ppat')->nullable()->after('id');
            });
        }

        // Tambahkan foreign key hanya jika tabel referensinya ada dan constraint belum dibuat.
        if (Schema::hasTable('public.ppat')) {
            $fkExists = collect(\DB::select("
                SELECT constraint_name FROM information_schema.table_constraints
                WHERE table_schema = 'public' AND table_name = 'users'
                AND constraint_type = 'FOREIGN KEY' AND constraint_name = 'users_id_ppat_foreign'
            "))->isNotEmpty();

            if (! $fkExists) {
                Schema::table('users', function (Blueprint $table) {
                    $table->foreign('id_ppat')
                        ->references('id')
                        ->on('public.ppat')
                        ->onDelete('set null');
                });
            }
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_ppat']);
            $table->dropColumn('id_ppat');
        });
    }
};
