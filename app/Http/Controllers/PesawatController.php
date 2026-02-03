<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pesawat;

class pesawatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesawat = Pesawat::paginate(10);

        return view('pesawat.indexpesawat', compact('pesawat'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_pesawat' => 'required|min:3',
            'tujuan'     => 'required|min:3',
            'harga'      => 'required|numeric|min:0',
        ]);

        Pesawat::create($request->all());

        return redirect()->route('pesawat.index');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pesawat' => 'required|min:3',
            'tujuan'     => 'required|min:3',
            'harga'      => 'required|numeric|min:0',
        ]);

        Pesawat::findOrFail($id)->update($request->all());
        return redirect()->route('pesawat.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Pesawat::findOrFail($id)->delete();

        return redirect()->route('pesawat.index');
    }
}
