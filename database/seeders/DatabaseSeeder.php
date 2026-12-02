<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([
            'PTIK01' => 'Pendidikan Teknik Informatika dan Komputer',
            'PAI01' => 'Pendidikan Agama Islam',
            'PMT01' => 'Pendidikan Matematika',
            'PBI01' => 'Pendidikan Bahasa Inggris',
        ] as $kode => $nama) {
            ProgramStudi::updateOrCreate(
                ['nama_prodi' => $nama],
                ['kode_prodi' => $kode]
            );
        }
    }
}
