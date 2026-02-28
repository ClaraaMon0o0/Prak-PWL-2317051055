<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'List Mata Kuliah',
            'mks'   => MataKuliah::all(),
        ];

        return view('list_mk', $data);
    }

    public function create()
    {
        return view('create_mk', [
            'title' => 'Create Mata Kuliah'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mk' => 'required',
            'sks'     => 'required|numeric',
        ]);

        MataKuliah::create([
            'nama_mk' => $request->input('nama_mk'),
            'sks'     => $request->input('sks'),
        ]);

        return redirect()->to('/mata_kuliah')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($uuid)
    {
        $mk = MataKuliah::findOrFail($uuid);
        return view('edit_mk', [
            'title' => 'Edit Mata Kuliah',
            'mk'    => $mk
        ]);
    }

    public function update(Request $request, $uuid)
    {
        $request->validate([
            'nama_mk' => 'required',
            'sks'     => 'required|numeric',
        ]);

        $mk = MataKuliah::findOrFail($uuid);
        $mk->update([
            'nama_mk' => $request->input('nama_mk'),
            'sks'     => $request->input('sks'),
        ]);

        return redirect()->to('/mata_kuliah')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($uuid)
    {
        $mk = MataKuliah::findOrFail($uuid);
        $mk->delete();

        return redirect()->to('/mata_kuliah')->with('success', 'Data berhasil dihapus!');
    }
}
