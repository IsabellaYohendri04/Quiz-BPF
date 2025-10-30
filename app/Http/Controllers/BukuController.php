<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $dataBuku = Buku::all();
    return view('buku.index', compact('dataBuku'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);


         $data['judul'] = $request->judul;
		 $data['penulis'] = $request->penulis;
		 $data['penerbit'] = $request->penerbit;
		 $data['tahun_terbit'] = $request->tahun_terbit;
		 $data['jumlah'] = $request->jumlah;


        Buku::create($data);

		 return redirect()->route('buku.index')->with('success','Data buku berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dataBuku = Buku::findOrFail($id);
        return view('buku.edit', compact('dataBuku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $buku_id = $id;
        $data = Buku::findOrFail($buku_id);
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);


         $data['judul'] = $request->judul;
		 $data['penulis'] = $request->penulis;
		 $data['penerbit'] = $request->penerbit;
		 $data['tahun_terbit'] = $request->tahun_terbit;
		 $data['jumlah'] = $request->jumlah;


        $data = buku::findOrFail($id);
        $data->update($request->all());
		return redirect()->route('buku.index')->with('success','Data buku berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $data= Buku:: findOrFail($id);
        $data-> delete();
         return redirect()->route('pelanggan.index')->with('success', 'Penghapusan Data Berhasil!');
    }
}
