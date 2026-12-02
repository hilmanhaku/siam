<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'program_studi_id' => ['nullable', 'integer', Rule::exists('program_studi', 'id')],
        ]);
        $search = trim($filters['search'] ?? '');
        $programStudiId = $filters['program_studi_id'] ?? null;

        $mahasiswa = Mahasiswa::with('programStudi')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nim', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->when($programStudiId, fn ($query) => $query->where('program_studi_id', $programStudiId))
            ->orderBy('nama')
            ->paginate(2)
            ->withQueryString();
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        return view('mahasiswa.index', compact('mahasiswa', 'programStudi', 'search', 'programStudiId'));
    }

    public function create(): View
    {
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        return view('mahasiswa.tambah', compact('programStudi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        Mahasiswa::create($data);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil disimpan.');
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        return view('mahasiswa.tambah', compact('mahasiswa', 'programStudi'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $data = $this->validatedData($request, $mahasiswa);
        $mahasiswa->update($data);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        return $request->validate([
            'nim' => ['required', 'string', 'max:20', Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'email' => ['required', 'email', 'max:100', Rule::unique('mahasiswa', 'email')->ignore($mahasiswa?->id)],
            'alamat' => ['required', 'string'],
            'program_studi_id' => ['required', 'exists:program_studi,id'],
        ]);
    }
}
