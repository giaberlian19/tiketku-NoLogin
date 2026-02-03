<?php

namespace App\Http\Controllers;

use App\Models\kereta;
use Illuminate\Http\Request;

class keretaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kereta = kereta::paginate(10);

        return view('kereta.indexkereta', compact('kereta'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_kereta' => 'required|min:3',
            'tujuan'  => 'required|min:3',
            'harga'  => 'required|numeric|min:0',
        ]);

        kereta::create($request->all());

        return redirect()->route('kereta.index');
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kereta' => 'required|min:3',
            'tujuan'  => 'required|min:3',
            'harga'  => 'required|numeric|min:0',
        ]);

        kereta::FindOrFail($id)->update($request->all());
        return redirect()->route('kereta.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        kereta::FindOrFail($id)->delete();
        return redirect()->route('kereta.index');
    }
}
