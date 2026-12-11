<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Skor;
use Illuminate\Http\Request;

class SkorController extends Controller
{
    private const JUMLAH_SOAL = 6;
    private const POIN_PER_SOAL = 10;

    public function index()
    {
        $data = Skor::orderByDesc('skor')->orderBy('created_at')->limit(10)->get();
        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pemain' => 'nullable|string|max:50',
            'jawaban' => 'required|array|size:' . self::JUMLAH_SOAL,
            'jawaban.*' => 'required|boolean',
        ]);

        // skor dan ending dihitung server dari jawaban
        $jumlahBenar = collect($data['jawaban'])->filter()->count();
        $skor = $jumlahBenar * self::POIN_PER_SOAL;

        if ($skor >= 50) {
            $ending = 'bagus';
        } elseif ($skor >= 30) {
            $ending = 'netral';
        } else {
            $ending = 'buruk';
        }

        $hasil = Skor::create([
            'nama_pemain' => $data['nama_pemain'] ?? 'Pemain',
            'jumlah_benar' => $jumlahBenar,
            'jawaban' => $data['jawaban'],
            'skor' => $skor,
            'ending' => $ending,
        ]);

        return response()->json($hasil, 201);
    }
}