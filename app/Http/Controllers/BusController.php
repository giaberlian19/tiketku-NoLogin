<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buses;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bus = Buses::paginate(10);
        return view('bus.indexbus', compact('bus'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_bus' => 'required|min:3',
            'tujuan'   => 'required|min:3',
            'harga'    => 'required|numeric|min:0',
        ]);

        Buses::create($request->all());

        return redirect()->route('bus.index');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_bus' => 'required|min:3',
            'tujuan'   => 'required|min:3',
            'harga'    => 'required|numeric|min:0',
        ]);

        Buses::findOrFail($id)->update($request->all());

        return redirect()->route('bus.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Buses::findOrFail($id)->delete();
        return redirect()->route('bus.index');
    }
}
