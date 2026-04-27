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
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('fullname');
            $table->string('NIM')->unique();
            $table->string('NIDN')->unique();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index() {
        $dosen = Dosen::all();
        return view('dosen.index', compact('dosen'));
    }

    public function create() {
        return view('dosen.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'nidn' => 'required|unique:dosens',
        ]);
        Dosen::create($request->all());
        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen) {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen) {
        $dosen->update($request->all());
        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil diupdate.');
    }

    public function destroy(Dosen $dosen) {
        $dosen->delete();
        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil dihapus.');
    }
}

<h1>Daftar Jurusan</h1>
<a href="{{ route('jurusan.create') }}">Tambah Data</a>
<table border="1">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Jurusan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jurusans as $j)
        <tr>
            <td>{{ $j->kode_jurusan }}</td>
            <td>{{ $j->nama_jurusan }}</td>
            <td>
                <a href="{{ route('jurusan.edit', $j->id) }}">Edit</a>
                <form action="{{ route('jurusan.destroy', $j->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<h1>Tambah Jurusan</h1>
<form action="{{ route('jurusan.store') }}" method="POST">
    @csrf
    <input type="text" name="kode_jurusan" placeholder="Kode Jurusan">
    <input type="text" name="nama_jurusan" placeholder="Nama Jurusan">
    <button type="submit">Simpan</button>
</form>

public function create() {
    $dosens = Dosen::all(); // Ambil semua data dosen
    return view('matakuliah.create', compact('dosens'));
}

<select name="dosen_id">
    @foreach($dosens as $d)
        <option value="{{ $d->id }}">{{ $d->nama_dosen }}</option>
    @endforeach
</select>
