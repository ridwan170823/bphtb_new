<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelayananBilling extends Model
{
    public const NILAI_WAJAR = 'WAJAR';
    public const NILAI_TIDAK_WAJAR = 'TIDAK_WAJAR';

    public const STATUS_BELUM_BAYAR = 'BELUM_BAYAR';
    public const STATUS_SUDAH_BAYAR = 'SUDAH_BAYAR';
    public const STATUS_KURANG_BAYAR = 'KURANG_BAYAR';

    public const JENIS_PENDAFTARAN_BARU = 'PENDAFTARAN_BARU';
    public const JENIS_PEMELIHARAAN_DATA = 'PEMELIHARAAN_DATA';

    protected $table = 'bphtb.pelayanan_billing';

    protected $fillable = [
        'pelayanan_id',
        'nilai_transaksi',
        'kode_billing',
        'tgl_terbit_billing',
        'nominal_tagihan',
        'status_pembayaran',
        'tgl_bayar',
        'nominal_dibayar',
        'nominal_kurang_bayar',
        'no_bukti_bayar',
        'bukti_bayar_file',
        'catatan_kurang_bayar',
        'perlu_penelitian_lapangan',
        'tgl_penelitian_lapangan',
        'hasil_penelitian_lapangan',
        'jenis_layanan',
        'no_pendaftaran_pertanahan',
        'tgl_pendaftaran_pertanahan',
        'no_akta_ppat',
        'tgl_penandatanganan_akta',
        'no_hat',
        'tgl_hat_terbit',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tgl_terbit_billing' => 'datetime',
        'tgl_bayar' => 'datetime',
        'tgl_penelitian_lapangan' => 'datetime',
        'tgl_pendaftaran_pertanahan' => 'datetime',
        'tgl_penandatanganan_akta' => 'datetime',
        'tgl_hat_terbit' => 'datetime',
        'perlu_penelitian_lapangan' => 'boolean',
        'nominal_tagihan' => 'decimal:2',
        'nominal_dibayar' => 'decimal:2',
        'nominal_kurang_bayar' => 'decimal:2',
    ];

    public function pelayanan()
    {
        return $this->belongsTo(Pelayanan::class, 'pelayanan_id', 'no_urut_p');
    }

    /**
     * Batas waktu pemeriksaan Bappenda sesuai kewajaran nilai transaksi
     * (mengikuti alur: wajar = maksimal 1 hari, tidak wajar = maksimal 3 hari).
     */
    public function batasHariPemeriksaan(): ?int
    {
        return match ($this->nilai_transaksi) {
            self::NILAI_WAJAR => 1,
            self::NILAI_TIDAK_WAJAR => 3,
            default => null,
        };
    }

    public function sudahLunas(): bool
    {
        return $this->status_pembayaran === self::STATUS_SUDAH_BAYAR;
    }

    public function selesai(): bool
    {
        return filled($this->no_hat) && filled($this->tgl_hat_terbit);
    }

    /**
     * Waktu mulai perhitungan SLA pemeriksaan: saat Kepala BKD memberi
     * persetujuan akhir (dari log status pelayanan terkait).
     */
    public function tglMulaiPemeriksaan(): ?\Illuminate\Support\Carbon
    {
        $log = $this->pelayanan?->statusLogs
            ?->firstWhere('status', Pelayanan::STATUS_SETUJU_KEPALA_BKD);

        return $log?->created_at;
    }

    /**
     * Batas waktu pemeriksaan (tanggal mulai + 1 atau 3 hari sesuai kewajaran nilai transaksi).
     */
    public function batasWaktuPemeriksaan(): ?\Illuminate\Support\Carbon
    {
        $mulai = $this->tglMulaiPemeriksaan();
        $hari = $this->batasHariPemeriksaan();

        if (! $mulai || ! $hari) {
            return null;
        }

        return (clone $mulai)->addDays($hari);
    }

    /**
     * Status SLA pemeriksaan & penerbitan kode billing:
     * MENUNGGU_PENILAIAN, DALAM_BATAS, LEWAT_BATAS, SELESAI_TEPAT_WAKTU, SELESAI_TERLAMBAT.
     */
    public function slaStatus(): string
    {
        $batas = $this->batasWaktuPemeriksaan();

        if (! $this->nilai_transaksi || ! $batas) {
            return 'MENUNGGU_PENILAIAN';
        }

        if ($this->tgl_terbit_billing) {
            return $this->tgl_terbit_billing->lessThanOrEqualTo($batas)
                ? 'SELESAI_TEPAT_WAKTU'
                : 'SELESAI_TERLAMBAT';
        }

        return now()->lessThanOrEqualTo($batas) ? 'DALAM_BATAS' : 'LEWAT_BATAS';
    }

    public static function slaStatusLabels(): array
    {
        return [
            'MENUNGGU_PENILAIAN' => 'Menunggu Penilaian Transaksi',
            'DALAM_BATAS' => 'Dalam Batas Waktu',
            'LEWAT_BATAS' => 'Lewat Batas Waktu',
            'SELESAI_TEPAT_WAKTU' => 'Selesai Tepat Waktu',
            'SELESAI_TERLAMBAT' => 'Selesai Terlambat',
        ];
    }
}
