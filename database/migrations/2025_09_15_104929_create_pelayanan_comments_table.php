<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bphtb.pelayanan_comments')) {
            Schema::create('bphtb.pelayanan_comments', function (Blueprint $table) {
                $table->id();
                $table->string('pelayanan_id');
                $table->unsignedBigInteger('user_id');
                $table->text('comment');
                $table->timestamp('created_at')->useCurrent();
            });

            return;
        }

        // Tabel sudah ada sebelumnya tapi mungkin strukturnya belum lengkap.
        Schema::table('bphtb.pelayanan_comments', function (Blueprint $table) {
            if (! Schema::hasColumn('bphtb.pelayanan_comments', 'pelayanan_id')) {
                $table->string('pelayanan_id')->nullable();
            }
            if (! Schema::hasColumn('bphtb.pelayanan_comments', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }
            if (! Schema::hasColumn('bphtb.pelayanan_comments', 'comment')) {
                $table->text('comment')->nullable();
            }
            if (! Schema::hasColumn('bphtb.pelayanan_comments', 'created_at')) {
                $table->timestamp('created_at')->useCurrent();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bphtb.pelayanan_comments');
    }
};
