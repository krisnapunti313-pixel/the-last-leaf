<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tanaman;
use Illuminate\Http\Request;

class TanamanController extends Controller
{
    private array $aturan = [
        'nama' => 'required|string|max:100',
        'nama_latin' => 'nullable|string|max:150',
        'deskripsi' => 'required|string',
        'manfaat' => 'nullable|string',
        'halaman' => 'nullable|integer',
    ];

    public function index()
    {
        return response()->json(['data' => Tanaman::orderBy('halaman')->get()]);
    }

    public function store(Request $request)
    {
        $tanaman = Tanaman::create($request->validate($this->aturan));
        return response()->json($tanaman, 201);
    }

    public function show(Tanaman $tanaman)
    {
        return response()->json($tanaman);
    }

    public function update(Request $request, Tanaman $tanaman)
    {
        $tanaman->update($request->validate($this->aturan));
        return response()->json($tanaman);
    }

    public function destroy(Tanaman $tanaman)
    {
        $tanaman->delete();
        return response()->json(['pesan' => 'Data dihapus']);
    }
}