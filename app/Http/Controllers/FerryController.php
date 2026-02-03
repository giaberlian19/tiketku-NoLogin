<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ferry;

class FerryController extends Controller
{
    public function index()
    {
        $ferry = Ferry::paginate(10);

        return view('ferry.indexFerry', compact('ferry'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ferry' => 'required|min:3',
            'tujuan'     => 'required|min:3',
            'harga'      => 'required|numeric|min:0',
        ]);

        Ferry::create($request->all());

        return redirect()->route('ferry.index');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ferry' => 'required|min:3',
            'tujuan'     => 'required|min:3',
            'harga'      => 'required|numeric|min:0',
        ]);

        Ferry::findOrFail($id)->update($request->all());

        return redirect()->route('ferry.index');
    }

    public function destroy($id)
    {
        Ferry::findOrFail($id)->delete();

        return redirect()->route('ferry.index');
    }
}
