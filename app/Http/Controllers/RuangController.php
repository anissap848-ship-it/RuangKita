<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    // GET: Menampilkan semua ruang
    public function index()
    {
        $ruangs = Ruang::all();

        return response()->json([
            'message' => 'Daftar ruang berhasil diambil',
            'data' => $ruangs
        ], 200);
    }

    // POST: Menambahkan ruang baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|array',
            'fasilitas.*' => 'string',
            'harga_per_jam' => 'required|numeric|min:0',
        ]);

        $ruang = Ruang::create($validated);

        return response()->json([
            'message' => 'Ruang berhasil ditambahkan',
            'data' => $ruang
        ], 201);
    }

    // GET: Menampilkan detail ruang
    public function show($id)
    {
        $ruang = Ruang::findOrFail($id);

        return response()->json([
            'message' => 'Detail ruang berhasil diambil',
            'data' => $ruang
        ], 200);
    }

    // PUT/PATCH: Mengubah data ruang
    public function update(Request $request, $id)
    {
        $ruang = Ruang::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'kapasitas' => 'sometimes|required|integer|min:1',
            'fasilitas' => 'nullable|array',
            'fasilitas.*' => 'string',
            'harga_per_jam' => 'sometimes|required|numeric|min:0',
        ]);

        $ruang->update($validated);

        return response()->json([
            'message' => 'Ruang berhasil diperbarui',
            'data' => $ruang
        ], 200);
    }

    // DELETE: Menghapus ruang
    public function destroy($id)
    {
        $ruang = Ruang::findOrFail($id);

        try {
            $ruang->delete();

            return response()->json([
                'message' => 'Ruang berhasil dihapus'
            ], 200);

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'message' => 'Ruang tidak dapat dihapus karena masih memiliki data booking'
            ], 409);
        }
    }

    // GET: Mengecek ketersediaan ruang berdasarkan tanggal
    public function ketersediaan(Request $request, $id)
    {
        $tanggal = $request->query('tanggal', now()->format('Y-m-d'));

        $bookings = \App\Models\Booking::where('ruang_id', $id)
            ->where('status', 'aktif')
            ->whereDate('waktu_mulai', $tanggal)
            ->get(['waktu_mulai', 'waktu_selesai']);

        return response()->json([
            'ruang_id' => (int) $id,
            'tanggal' => $tanggal,
            'jadwal_terpakai' => $bookings
        ], 200);
    }
}
