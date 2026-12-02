<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_student_pages_load(): void
    {
        $this->get('/mahasiswa')
            ->assertOk()
            ->assertSee('Data Mahasiswa')
            ->assertSee('Cari NIM atau Nama')
            ->assertSee('Semua Program Studi');

        $this->get('/mahasiswa/tambah')
            ->assertOk()
            ->assertSee('Form Tambah Mahasiswa')
            ->assertSee('name="program_studi_id"', false);
    }

    public function test_student_list_searches_filters_and_keeps_query_on_next_page(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'TEST-PAGE-ONE',
            'nama_prodi' => 'Program Studi Uji Pagination',
        ]);
        $otherProgramStudi = ProgramStudi::create([
            'kode_prodi' => 'TEST-PAGE-TWO',
            'nama_prodi' => 'Program Studi Lain',
        ]);

        foreach ([
            ['NIM-MOD13PROBE-ONE', 'Aardvark', $programStudi->id],
            ['NIM-SECOND-TWO', 'Mod13probe Beta', $programStudi->id],
            ['NIM-THIRD-THREE', 'Mod13probe Gamma', $programStudi->id],
            ['NIM-OTHER-FOUR', 'Mod13probe Delta', $otherProgramStudi->id],
        ] as $index => [$nim, $nama, $programStudiId]) {
            Mahasiswa::create([
                'nim' => $nim,
                'nama' => $nama,
                'jenis_kelamin' => 'Laki-laki',
                'email' => "mahasiswa-lookup-{$index}@example.test",
                'alamat' => 'Alamat untuk pengujian',
                'program_studi_id' => $programStudiId,
            ]);
        }

        $response = $this->get(route('mahasiswa.index', [
            'search' => 'mod13probe',
            'program_studi_id' => $programStudi->id,
        ]));

        $response->assertOk()
            ->assertSee('NIM-MOD13PROBE-ONE')
            ->assertSee('Mod13probe Beta')
            ->assertDontSee('Mod13probe Gamma')
            ->assertDontSee('Mod13probe Delta')
            ->assertSee('value="mod13probe"', false);

        $mahasiswa = $response->viewData('mahasiswa');
        $this->assertSame(3, $mahasiswa->total());

        parse_str(parse_url($mahasiswa->nextPageUrl(), PHP_URL_QUERY), $nextPageQuery);
        $this->assertSame('mod13probe', $nextPageQuery['search']);
        $this->assertSame((string) $programStudi->id, $nextPageQuery['program_studi_id']);

        $this->get($mahasiswa->nextPageUrl())
            ->assertOk()
            ->assertSee('Mod13probe Gamma')
            ->assertDontSee('Mod13probe Delta');
    }

    public function test_program_study_endpoint_returns_database_records(): void
    {
        $this->getJson('/data-program-studi')
            ->assertOk()
            ->assertJsonStructure([
                '*' => ['id', 'kode_prodi', 'nama_prodi'],
            ]);
    }

    public function test_student_form_rejects_missing_fields_and_unknown_program_study(): void
    {
        $this->from(route('mahasiswa.create'))
            ->post(route('mahasiswa.store'), [
                'program_studi_id' => 999999,
            ])
            ->assertRedirect(route('mahasiswa.create'))
            ->assertSessionHasErrors([
                'nim',
                'nama',
                'jenis_kelamin',
                'email',
                'alamat',
                'program_studi_id',
            ]);
    }

    public function test_student_form_rejects_duplicate_nim_and_email(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'TEST-DUPLICATE',
            'nama_prodi' => 'Program Studi Uji Duplikat',
        ]);
        $existing = [
            'nim' => 'NIM-TEST-DUPLICATE',
            'nama' => 'Mahasiswa Pertama',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'mahasiswa-pertama@example.test',
            'alamat' => 'Alamat untuk pengujian',
            'program_studi_id' => $programStudi->id,
        ];
        Mahasiswa::create($existing);

        $this->from(route('mahasiswa.create'))
            ->post(route('mahasiswa.store'), array_merge($existing, [
                'nama' => 'Mahasiswa Kedua',
            ]))
            ->assertRedirect(route('mahasiswa.create'))
            ->assertSessionHasErrors(['nim', 'email']);
    }

    public function test_student_update_rejects_another_students_nim_and_email(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'TEST-UPD-DUP',
            'nama_prodi' => 'Program Studi Uji Duplikat Update',
        ]);
        $first = Mahasiswa::create([
            'nim' => 'NIM-UPDATE-FIRST',
            'nama' => 'Mahasiswa Pertama',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'mahasiswa-update-first@example.test',
            'alamat' => 'Alamat untuk pengujian',
            'program_studi_id' => $programStudi->id,
        ]);
        $second = Mahasiswa::create([
            'nim' => 'NIM-UPDATE-SECOND',
            'nama' => 'Mahasiswa Kedua',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'mahasiswa-update-second@example.test',
            'alamat' => 'Alamat untuk pengujian',
            'program_studi_id' => $programStudi->id,
        ]);

        $this->from(route('mahasiswa.edit', $first))
            ->put(route('mahasiswa.update', $first), [
                'nim' => $second->nim,
                'nama' => 'Nama yang Tidak Boleh Disimpan',
                'jenis_kelamin' => $first->jenis_kelamin,
                'email' => $second->email,
                'alamat' => $first->alamat,
                'program_studi_id' => $programStudi->id,
            ])
            ->assertRedirect(route('mahasiswa.edit', $first))
            ->assertSessionHasErrors(['nim', 'email']);

        $this->assertDatabaseHas('mahasiswa', [
            'id' => $first->id,
            'nim' => $first->nim,
            'email' => $first->email,
            'nama' => $first->nama,
        ]);
    }

    public function test_dashboard_uses_current_database_counts(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'TEST-DASHBOARD',
            'nama_prodi' => 'Program Studi Uji Dashboard',
        ]);
        Mahasiswa::create([
            'nim' => 'NIM-TEST-DASHBOARD',
            'nama' => 'Mahasiswa Dashboard',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'mahasiswa-dashboard@example.test',
            'alamat' => 'Alamat untuk pengujian',
            'program_studi_id' => $programStudi->id,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('jumlahMahasiswa', Mahasiswa::count())
            ->assertViewHas('jumlahProgramStudi', ProgramStudi::count());
    }

    public function test_student_can_be_created_updated_and_deleted(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'TEST-CRUD',
            'nama_prodi' => 'Program Studi Uji CRUD',
        ]);
        $data = [
            'nim' => 'NIM-TEST-CRUD',
            'nama' => 'Mahasiswa Uji',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'mahasiswa-ujicrud@example.test',
            'alamat' => 'Alamat untuk pengujian',
            'program_studi_id' => $programStudi->id,
        ];

        $this->post(route('mahasiswa.store'), $data)
            ->assertRedirect(route('mahasiswa.index'))
            ->assertSessionHas('success', 'Data mahasiswa berhasil disimpan.');
        $this->assertDatabaseHas('mahasiswa', ['nim' => $data['nim']]);
        $this->get(route('mahasiswa.index', ['search' => $data['nim']]))
            ->assertOk()
            ->assertSee($data['nim'])
            ->assertSee($data['nama'])
            ->assertSee($programStudi->nama_prodi);

        $mahasiswa = Mahasiswa::where('nim', $data['nim'])->firstOrFail();
        $this->get(route('mahasiswa.edit', $mahasiswa))
            ->assertOk()
            ->assertSee('Edit Mahasiswa')
            ->assertSee('value="' . $data['nim'] . '"', false)
            ->assertSee('value="' . $data['email'] . '"', false)
            ->assertSee('name="_method" value="PUT"', false);

        $this->put(route('mahasiswa.update', $mahasiswa), array_merge($data, [
            'nama' => 'Nama Mahasiswa Diperbarui',
        ]))->assertRedirect(route('mahasiswa.index'));
        $this->assertDatabaseHas('mahasiswa', [
            'nim' => $data['nim'],
            'nama' => 'Nama Mahasiswa Diperbarui',
        ]);

        $this->delete(route('mahasiswa.destroy', $mahasiswa))
            ->assertRedirect(route('mahasiswa.index'));
        $this->assertDatabaseMissing('mahasiswa', ['nim' => $data['nim']]);
    }
}
