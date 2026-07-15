<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;


class BukuController extends Controller
{
    public function form()
    {
        return view('form-buku');
    }

    public function store(Request $request)
    {
        Buku::create($request->all());
        return redirect()->route('form.buku')->with('sukses', 'Data Berhasil Ditambah');
    }


    // untuk tampilkan data
    public function data()
    {
        $data = Buku::all();
        return view('data-buku', compact('data'));
    }


    public function edit(String $id)
    {
        $item = Buku::findOrFail($id);
        return view('edit-buku', compact('item'));
    }

    public function update(Request $request, String $id)
     {
           $item = Buku::findOrFail($id);
           $item->update($request->all());
           return redirect()->route('data.buku')->with('sukses', 'Data berhasil ditambahkan');
     }

     public function hapus($id)
     {
        $item = Buku::findOrFail($id);
        $item->delete();
        return redirect()->route('data.buku')->with('sukses', 'Data berhasil ditambahkan');

     }
}
