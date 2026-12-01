<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\{Ruang, Booking};

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_200() {
        $response = $this->get('/health');
        $response->assertStatus(200);
    }

    public function test_booking_berhasil_memenuhi_syarat() {
        $ruang = Ruang::create(['nama'=>'A', 'kapasitas'=>10, 'harga_per_jam'=>100000]);
        $response = $this->postJson('/api/bookings', [
            'ruang_id'=>$ruang->id, 'nama_pemesan'=>'Rani', 'jumlah_peserta'=>5,
            'waktu_mulai'=>'2026-12-01 09:00:00', 'waktu_selesai'=>'2026-12-01 11:00:00'
        ]);
        $response->assertStatus(201);
    }

    public function test_tolak_booking_jika_kapasitas_berlebih() {
        $ruang = Ruang::create(['nama'=>'A', 'kapasitas'=>10, 'harga_per_jam'=>100000]);
        $response = $this->postJson('/api/bookings', [
            'ruang_id'=>$ruang->id, 'nama_pemesan'=>'Rani', 'jumlah_peserta'=>20,
            'waktu_mulai'=>'2026-12-01 09:00:00', 'waktu_selesai'=>'2026-12-01 11:00:00'
        ]);
        $response->assertStatus(400);
    }

    public function test_tolak_booking_tumpang_tindih() {
        $ruang = Ruang::create(['nama'=>'A', 'kapasitas'=>10, 'harga_per_jam'=>100000]);
        Booking::create(['ruang_id'=>$ruang->id, 'nama_pemesan'=>'Budi', 'jumlah_peserta'=>5, 'waktu_mulai'=>'2026-12-01 09:00:00', 'waktu_selesai'=>'2026-12-01 12:00:00', 'total_harga'=>300000]);

        $response = $this->postJson('/api/bookings', [
            'ruang_id'=>$ruang->id, 'nama_pemesan'=>'Rani', 'jumlah_peserta'=>5,
            'waktu_mulai'=>'2026-12-01 11:00:00', 'waktu_selesai'=>'2026-12-01 13:00:00'
        ]);
        $response->assertStatus(400);
    }

    public function test_denda_50_persen_jika_batal_mepet() {
        $ruang = Ruang::create(['nama'=>'A', 'kapasitas'=>10, 'harga_per_jam'=>100000]);
        $booking = Booking::create(['ruang_id'=>$ruang->id, 'nama_pemesan'=>'Rani', 'jumlah_peserta'=>5, 'waktu_mulai'=>now()->addHours(1), 'waktu_selesai'=>now()->addHours(3), 'total_harga'=>200000]);

        $response = $this->postJson("/api/bookings/{$booking->id}/cancel");
        $response->assertStatus(200)->assertJson(['denda' => 100000]);
    }
}
