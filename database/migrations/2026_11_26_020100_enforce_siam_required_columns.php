<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'program_studi' => [
                'kode_prodi' => 'VARCHAR(20) NOT NULL',
                'nama_prodi' => 'VARCHAR(100) NOT NULL',
            ],
            'mahasiswa' => [
                'nim' => 'VARCHAR(20) NOT NULL',
                'nama' => 'VARCHAR(100) NOT NULL',
                'jenis_kelamin' => 'VARCHAR(20) NOT NULL',
                'email' => 'VARCHAR(100) NOT NULL',
                'alamat' => 'TEXT NOT NULL',
                'program_studi_id' => 'BIGINT UNSIGNED NOT NULL',
            ],
        ];

        foreach ($columns as $table => $definitions) {
            foreach ($definitions as $column => $definition) {
                if (! Schema::hasColumn($table, $column)) {
                    throw new RuntimeException("Required column {$table}.{$column} is missing.");
                }

                $isNullable = DB::table('information_schema.columns')
                    ->where('table_schema', DB::getDatabaseName())
                    ->where('table_name', $table)
                    ->where('column_name', $column)
                    ->value('is_nullable') === 'YES';

                if (! $isNullable) {
                    continue;
                }

                if (DB::table($table)->whereNull($column)->exists()) {
                    throw new RuntimeException(
                        "Cannot require {$table}.{$column}: existing records contain NULL values."
                    );
                }

                DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` {$definition}");
            }
        }
    }

    public function down(): void
    {
        // Keep required fields required when rolling back to avoid weakening the schema.
    }
};
