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
        $columns = [
            'ktp' => 'aktif',
            'sertifikat' => 'ktp',
            'fc_spptpbb' => 'sertifikat',
            'denah_lokasi' => 'fc_spptpbb',
            'bukti_lunas_pbb' => 'denah_lokasi',
            'fc_kartukeluarga' => 'bukti_lunas_pbb',
            'sspd_diisi' => 'fc_kartukeluarga',
            'surat_k_w_p' => 'sspd_diisi',
            'sk_lurah' => 'surat_k_w_p',
            'fc_surat_waris' => 'sk_lurah',
            's_permohonan' => 'fc_surat_waris',
            's_pernyataan' => 's_permohonan',
            'b_p_pln' => 's_pernyataan',
        ];

        Schema::table('bphtb.persyaratan', function (Blueprint $table) use ($columns) {
            foreach ($columns as $column => $after) {
                if (! Schema::hasColumn('bphtb.persyaratan', $column)) {
                    $table->string($column)->nullable()->after($after);
                }
            }
        });
    }

    public function down()
    {
        Schema::table('bphtb.persyaratan', function (Blueprint $table) {
            $columns = [
                'ktp', 'sertifikat', 'fc_spptpbb', 'denah_lokasi', 'bukti_lunas_pbb',
                'fc_kartukeluarga', 'sspd_diisi', 'surat_k_w_p', 'sk_lurah',
                'fc_surat_waris', 's_permohonan', 's_pernyataan', 'b_p_pln',
            ];
            $existing = array_filter($columns, fn ($c) => Schema::hasColumn('bphtb.persyaratan', $c));
            if ($existing) {
                $table->dropColumn($existing);
            }
        });
    }
};
