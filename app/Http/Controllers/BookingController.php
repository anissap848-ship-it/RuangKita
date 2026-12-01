<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'ruang_id' => 'required|exists:ruangs,id',
            'nama_pemesan' => 'required|string|max:255',
            'jumlah_peserta' => 'required|integer|min:1',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
        ]);

        // Ambil data ruang
        $ruang = Ruang::findOrFail($validated['ruang_id']);

        // Parsing waktu booking
        $mulai = Carbon::parse($validated['waktu_mulai']);
        $selesai = Carbon::parse($validated['waktu_selesai']);

        // Validasi kapasitas
        if ($validated['jumlah_peserta'] > $ruang->kapasitas) {
            return response()->json([
                'error' => 'Kapasitas berlebih'
            ], 400);
        }

        // Hitung durasi dalam menit
        $durasiMenit = $mulai->diffInMinutes($selesai);

        // Validasi durasi dan jam operasional
        if (
            $durasiMenit < 60 ||
            $durasiMenit > 480 ||
            $mulai->format('H:i') < '08:00' ||
            $selesai->format('H:i') > '21:00'
        ) {
            return response()->json([
                'error' => 'Durasi 1-8 jam dan operasional 08:00-21:00'
            ], 400);
        }

        // Cek jadwal bentrok
        $overlap = Booking::where('ruang_id', $ruang->id)
            ->where('status', 'aktif')
            ->where(function ($q) use ($mulai, $selesai) {
                $q->where('waktu_mulai', '<', $selesai)
                  ->where('waktu_selesai', '>', $mulai);
            })
            ->exists();

        if ($overlap) {
            return response()->json([
                'error' => 'Waktu tumpang tindih'
            ], 400);
        }

        // Hitung total harga
        $durasiJam = $durasiMenit / 60;
        $totalHarga = $durasiJam * $ruang->harga_per_jam;

        // Simpan booking
        $booking = Booking::create([
            'ruang_id' => $ruang->id,
            'nama_pemesan' => $validated['nama_pemesan'],
            'jumlah_peserta' => $validated['jumlah_peserta'],
            'waktu_mulai' => $mulai,
            'waktu_selesai' => $selesai,
            'total_harga' => $totalHarga,
        ]);

        return response()->json($booking, 201);
    }

    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);

        $selisihJam = now()->diffInRealHours(
            Carbon::parse($booking->waktu_mulai),
            false
        );

        if ($selisihJam >= 0 && $selisihJam < 2) {
            $booking->denda = $booking->total_harga * 0.5;
        }

        $booking->status = 'batal';
        $booking->save();

        return response()->json([
            'message' => 'Batal',
            'denda' => $booking->denda
        ]);
    }
}
