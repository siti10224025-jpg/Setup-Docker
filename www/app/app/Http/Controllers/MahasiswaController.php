<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $dataMahasiswa = Mahasiswa::all();
        return view('mahasiswa', compact('dataMahasiswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'jurusan' => 'required',
        ]);

        Mahasiswa::create($request->all());

        return redirect('/mahasiswa')->with('sukses', 'Data berhasil disimpan!');
    }

    public function destroy($id)
    {
        Mahasiswa::find($id)->delete();
        return redirect('/mahasiswa')->with('sukses', 'Data berhasil dihapus!');
    }
}