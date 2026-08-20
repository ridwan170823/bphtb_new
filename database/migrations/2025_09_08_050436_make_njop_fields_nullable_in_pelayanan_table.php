<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['njop_bumi', 'njop_bng', 'akumulasi'] as $column) {
            $this->convertToNullableBigint($column);
        }
    }

    public function down(): void
    {
        foreach (['njop_bumi', 'njop_bng', 'akumulasi'] as $column) {
            // Kembalikan ke NOT NULL hanya jika tidak ada baris NULL (aman untuk rollback).
            $hasNull = DB::selectOne("
                SELECT EXISTS (SELECT 1 FROM bphtb.pelayanan WHERE {$column} IS NULL) AS has_null
            ")->has_null;

            if (! $hasNull) {
                DB::statement("ALTER TABLE bphtb.pelayanan ALTER COLUMN {$column} SET NOT NULL");
            }
        }
    }

    /**
     * Ubah kolom legacy (bisa jadi varchar/text/numeric berformat "1.500.000")
     * menjadi bigint nullable, dengan membersihkan karakter non-digit dulu
     * agar tidak gagal saat auto-cast oleh PostgreSQL.
     */
    private function convertToNullableBigint(string $column): void
    {
        $info = DB::selectOne("
            SELECT data_type, is_nullable FROM information_schema.columns
            WHERE table_schema = 'bphtb' AND table_name = 'pelayanan' AND column_name = ?
        ", [$column]);

        if (! $info) {
            return; // kolom tidak ditemukan, lewati
        }

        if ($info->data_type !== 'bigint') {
            DB::statement("
                ALTER TABLE bphtb.pelayanan
                ALTER COLUMN {$column} TYPE bigint
                USING NULLIF(regexp_replace({$column}::text, '[^0-9]', '', 'g'), '')::bigint
            ");
        }

        if ($info->is_nullable === 'NO') {
            DB::statement("ALTER TABLE bphtb.pelayanan ALTER COLUMN {$column} DROP NOT NULL");
        }
    }
};
