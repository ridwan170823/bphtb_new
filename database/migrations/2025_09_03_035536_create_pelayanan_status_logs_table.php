<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bphtb.pelayanan_status_logs')) {
            Schema::create('bphtb.pelayanan_status_logs', function (Blueprint $table) {
                $table->id();
                $table->string('pelayanan_id');
                $table->string('status');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->text('catatan')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });

            return;
        }

        // Tabel sudah ada sebelumnya (mis. dari percobaan migrasi lama) tapi mungkin
        // strukturnya belum lengkap — tambahkan kolom yang hilang satu per satu.
        Schema::table('bphtb.pelayanan_status_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('bphtb.pelayanan_status_logs', 'pelayanan_id')) {
                $table->string('pelayanan_id')->nullable();
            }
            if (! Schema::hasColumn('bphtb.pelayanan_status_logs', 'status')) {
                $table->string('status')->nullable();
            }
            if (! Schema::hasColumn('bphtb.pelayanan_status_logs', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }
            if (! Schema::hasColumn('bphtb.pelayanan_status_logs', 'catatan')) {
                $table->text('catatan')->nullable();
            }
            if (! Schema::hasColumn('bphtb.pelayanan_status_logs', 'created_at')) {
                $table->timestamp('created_at')->useCurrent();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bphtb.pelayanan_status_logs');
    }
};
