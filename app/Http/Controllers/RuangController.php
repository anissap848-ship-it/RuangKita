<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function index()
    {
        return response()->json(Ruang::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'kapasitas' => 'required|integer',
            'harga_per_jam' => 'required|numeric'
        ]);

        return response()->json(Ruang::create($validated), 201);
    }
}
