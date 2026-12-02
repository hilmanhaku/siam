<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_studi', function (Blueprint $table) {
            if (! Schema::hasColumn('program_studi', 'kode_prodi')) {
                $table->string('kode_prodi', 20)->nullable()->unique();
            }

            if (! Schema::hasColumn('program_studi', 'nama_prodi')) {
                $table->string('nama_prodi', 100)->nullable();
            }
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            if (! Schema::hasColumn('mahasiswa', 'nim')) {
                $table->string('nim', 20)->nullable()->unique();
            }

            if (! Schema::hasColumn('mahasiswa', 'nama')) {
                $table->string('nama', 100)->nullable();
            }

            if (! Schema::hasColumn('mahasiswa', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 20)->nullable();
            }

            if (! Schema::hasColumn('mahasiswa', 'email')) {
                $table->string('email', 100)->nullable()->unique();
            }

            if (! Schema::hasColumn('mahasiswa', 'alamat')) {
                $table->text('alamat')->nullable();
            }

            if (! Schema::hasColumn('mahasiswa', 'program_studi_id')) {
                $table->foreignId('program_studi_id')
                    ->nullable()
                    ->constrained('program_studi')
                    ->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        // Keep repaired columns so rolling back cannot delete data entered afterward.
    }
};
