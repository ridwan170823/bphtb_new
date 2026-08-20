<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bphtb.pelayanan_billing')) {
            Schema::create('bphtb.pelayanan_billing', function (Blueprint $table) {
                $table->id();
                $table->string('pelayanan_id'); // no_urut_p, relasi 1:1 ke bphtb.pelayanan

                $table->string('nilai_transaksi')->nullable();

                $table->string('kode_billing')->nullable();
                $table->timestamp('tgl_terbit_billing')->nullable();
                $table->decimal('nominal_tagihan', 18, 2)->nullable();

                $table->string('status_pembayaran')->default('BELUM_BAYAR');
                $table->timestamp('tgl_bayar')->nullable();
                $table->decimal('nominal_dibayar', 18, 2)->nullable();
                $table->decimal('nominal_kurang_bayar', 18, 2)->nullable();
                $table->string('no_bukti_bayar')->nullable();
                $table->string('bukti_bayar_file')->nullable();
                $table->text('catatan_kurang_bayar')->nullable();

                $table->boolean('perlu_penelitian_lapangan')->default(false);
                $table->timestamp('tgl_penelitian_lapangan')->nullable();
                $table->text('hasil_penelitian_lapangan')->nullable();

                $table->string('jenis_layanan')->nullable();
                $table->string('no_pendaftaran_pertanahan')->nullable();
                $table->timestamp('tgl_pendaftaran_pertanahan')->nullable();
                $table->string('no_akta_ppat')->nullable();
                $table->timestamp('tgl_penandatanganan_akta')->nullable();

                $table->string('no_hat')->nullable();
                $table->timestamp('tgl_hat_terbit')->nullable();

                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });

            Schema::table('bphtb.pelayanan_billing', function (Blueprint $table) {
                $table->unique('pelayanan_id', 'pelayanan_billing_pelayanan_id_unique');
            });

            return;
        }

        // Tabel sudah ada sebelumnya tapi mungkin strukturnya belum lengkap.
        $expected = [
            'pelayanan_id' => fn (Blueprint $t) => $t->string('pelayanan_id')->nullable(),
            'nilai_transaksi' => fn (Blueprint $t) => $t->string('nilai_transaksi')->nullable(),
            'kode_billing' => fn (Blueprint $t) => $t->string('kode_billing')->nullable(),
            'tgl_terbit_billing' => fn (Blueprint $t) => $t->timestamp('tgl_terbit_billing')->nullable(),
            'nominal_tagihan' => fn (Blueprint $t) => $t->decimal('nominal_tagihan', 18, 2)->nullable(),
            'status_pembayaran' => fn (Blueprint $t) => $t->string('status_pembayaran')->default('BELUM_BAYAR'),
            'tgl_bayar' => fn (Blueprint $t) => $t->timestamp('tgl_bayar')->nullable(),
            'nominal_dibayar' => fn (Blueprint $t) => $t->decimal('nominal_dibayar', 18, 2)->nullable(),
            'nominal_kurang_bayar' => fn (Blueprint $t) => $t->decimal('nominal_kurang_bayar', 18, 2)->nullable(),
            'no_bukti_bayar' => fn (Blueprint $t) => $t->string('no_bukti_bayar')->nullable(),
            'bukti_bayar_file' => fn (Blueprint $t) => $t->string('bukti_bayar_file')->nullable(),
            'catatan_kurang_bayar' => fn (Blueprint $t) => $t->text('catatan_kurang_bayar')->nullable(),
            'perlu_penelitian_lapangan' => fn (Blueprint $t) => $t->boolean('perlu_penelitian_lapangan')->default(false),
            'tgl_penelitian_lapangan' => fn (Blueprint $t) => $t->timestamp('tgl_penelitian_lapangan')->nullable(),
            'hasil_penelitian_lapangan' => fn (Blueprint $t) => $t->text('hasil_penelitian_lapangan')->nullable(),
            'jenis_layanan' => fn (Blueprint $t) => $t->string('jenis_layanan')->nullable(),
            'no_pendaftaran_pertanahan' => fn (Blueprint $t) => $t->string('no_pendaftaran_pertanahan')->nullable(),
            'tgl_pendaftaran_pertanahan' => fn (Blueprint $t) => $t->timestamp('tgl_pendaftaran_pertanahan')->nullable(),
            'no_akta_ppat' => fn (Blueprint $t) => $t->string('no_akta_ppat')->nullable(),
            'tgl_penandatanganan_akta' => fn (Blueprint $t) => $t->timestamp('tgl_penandatanganan_akta')->nullable(),
            'no_hat' => fn (Blueprint $t) => $t->string('no_hat')->nullable(),
            'tgl_hat_terbit' => fn (Blueprint $t) => $t->timestamp('tgl_hat_terbit')->nullable(),
            'created_by' => fn (Blueprint $t) => $t->unsignedBigInteger('created_by')->nullable(),
            'updated_by' => fn (Blueprint $t) => $t->unsignedBigInteger('updated_by')->nullable(),
        ];

        Schema::table('bphtb.pelayanan_billing', function (Blueprint $table) use ($expected) {
            foreach ($expected as $column => $definer) {
                if (! Schema::hasColumn('bphtb.pelayanan_billing', $column)) {
                    $definer($table);
                }
            }
            if (! Schema::hasColumn('bphtb.pelayanan_billing', 'created_at')) {
                $table->timestamps();
            }
        });

        $indexExists = collect(\DB::select("
            SELECT indexname FROM pg_indexes
            WHERE schemaname = 'bphtb' AND tablename = 'pelayanan_billing'
            AND indexname = 'pelayanan_billing_pelayanan_id_unique'
        "))->isNotEmpty();

        if (! $indexExists) {
            Schema::table('bphtb.pelayanan_billing', function (Blueprint $table) {
                $table->unique('pelayanan_id', 'pelayanan_billing_pelayanan_id_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bphtb.pelayanan_billing');
    }
};
