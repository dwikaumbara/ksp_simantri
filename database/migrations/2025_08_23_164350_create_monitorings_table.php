<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('monitorings', function (Blueprint $table) {
            $table->string('gambarTrx');
        });

        Schema::create('monitorings', function (Blueprint $table) {
            if (Schema::hasColumn('monitorings', 'gambarNpm')) {
                $table->dropColumn('gambarNpm');
            }
            $table->id();
            $table->string('nama_npm');
            $table->string('gambarNpm')->nullable();
            $table->string('nama_sam'); 
            $table->string('gambarSam')->nullable();
            $table->string('nama_emx');
            $table->string('gambarEmx')->nullable();
            $table->string('tgl_monit');
            $table->string('nama_trx');
            $table->string('gambarTrx')->nullable();
            $table->string('user_pegawai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monitorings');

        Schema::table('monitorings', function (Blueprint $table) {
        $table->dropColumn('gambarTrx');
    });

        Schema::table('monitorings', function (Blueprint $table) {
            // Kalau rollback, kolom dihapus
            if (Schema::hasColumn('monitorings', 'gambarNpm')) {
                $table->dropColumn('gambarNpm');
            }
        });
    }
};
