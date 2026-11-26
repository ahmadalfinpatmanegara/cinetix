<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin & User Biasa
        $admin = User::create([
            'name' => 'Admin Bioskop',
            'email' => 'admin@eticketing.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $user = User::create([
            'name' => 'Muhammad Fawwaz',
            'email' => 'user@eticketing.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 2. Buat Studio & Generate Kursi Otomatis
        $studio1 = Studio::create([
            'name' => 'Studio 1 (Reguler)',
            'total_rows' => 5,      // Baris A - E
            'seats_per_row' => 8,   // Kursi 1 - 8
        ]);

        $rows = ['A', 'B', 'C', 'D', 'E'];
        foreach ($rows as $row) {
            for ($num = 1; $num <= $studio1->seats_per_row; $num++) {
                Seat::create([
                    'studio_id' => $studio1->id,
                    'seat_code' => $row . $num,
                ]);
            }
        }

        // 3. Buat Data Film Contoh (Termasuk format HTML untuk WYSIWYG)
        $movie1 = Movie::create([
            'title' => 'Dune: Part Two',
            'slug' => Str::slug('Dune: Part Two'),
            'synopsis' => '<p>Paul Atreides bersatu dengan Chani dan bangsa Fremen dalam misi balas dendam terhadap para konspirator yang menghancurkan keluarganya.</p>',
            'genre' => 'Sci-Fi / Adventure',
            'duration_minutes' => 166,
            'poster_path' => null,
            'release_date' => '2024-03-01',
        ]);

        $movie2 = Movie::create([
            'title' => 'Oppenheimer',
            'slug' => Str::slug('Oppenheimer'),
            'synopsis' => '<p>Kisah ilmuwan Amerika J. Robert Oppenheimer dan perannya dalam pengembangan bom atom selama Perang Dunia II.</p>',
            'genre' => 'Biography / Drama',
            'duration_minutes' => 180,
            'poster_path' => null,
            'release_date' => '2023-07-21',
        ]);

        // 4. Buat Jadwal Tayang
        $showtime = Showtime::create([
            'movie_id' => $movie1->id,
            'studio_id' => $studio1->id,
            'show_date' => now()->addDays(1)->toDateString(),
            'start_time' => '19:30:00',
            'price' => 50000,
        ]);

        // 5. Buat 1 Contoh Booking
        $firstSeat = Seat::where('studio_id', $studio1->id)->where('seat_code', 'C4')->first();

        Booking::create([
            'booking_code' => 'BKG-' . strtoupper(Str::random(6)),
            'user_id' => $user->id,
            'showtime_id' => $showtime->id,
            'seat_id' => $firstSeat->id,
            'total_price' => $showtime->price,
            'status' => 'confirmed',
        ]);
    }
}