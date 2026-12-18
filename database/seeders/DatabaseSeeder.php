<?php

namespace Database\Seeders;

use App\Models\Bean;
use App\Models\BrewLog;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'barista@androngawi.coffee'],
            [
                'name' => 'Barista Androngawi',
                'password' => Hash::make('password'),
            ]
        );

        if ($user->beans()->count() > 0) {
            return;
        }

        $gayo = Bean::create([
            'user_id' => $user->id,
            'nama_kopi' => 'Gayo Pantan Musara',
            'roastery' => 'Androngawi Roasters',
            'origin' => 'Aceh Gayo',
            'proses' => 'Washed',
            'roast_level' => 'Light-Medium',
            'roast_date' => now()->subDays(9)->toDateString(),
            'berat_awal_gram' => 250,
            'sisa_gram' => 250,
            'status' => 'aktif',
        ]);

        $flores = Bean::create([
            'user_id' => $user->id,
            'nama_kopi' => 'Flores Bajawa Honey',
            'roastery' => 'Androngawi Roasters',
            'origin' => 'Ngada, Flores',
            'proses' => 'Honey',
            'roast_level' => 'Medium',
            'roast_date' => now()->subDays(3)->toDateString(),
            'berat_awal_gram' => 200,
            'sisa_gram' => 200,
            'status' => 'aktif',
        ]);

        $halu = Bean::create([
            'user_id' => $user->id,
            'nama_kopi' => 'Gunung Halu Pink Banana',
            'roastery' => 'Kopi Nusantara Lab',
            'origin' => 'Bandung Barat',
            'proses' => 'Anaerobic Natural',
            'roast_level' => 'Light',
            'roast_date' => now()->subDays(22)->toDateString(),
            'berat_awal_gram' => 150,
            'sisa_gram' => 150,
            'status' => 'aktif',
        ]);

        $brew1 = BrewLog::create([
            'user_id' => $user->id,
            'bean_id' => $gayo->id,
            'alat_seduh' => 'V60',
            'grind_size' => '22 klik Comandante',
            'dose_gram' => 15,
            'yield_gram' => 250,
            'waktu_detik' => 155,
            'suhu_air' => 92.5,
            'tasting_notes' => 'Jasmine floral, peach acidity yang cerah, aftertaste madu bersih.',
            'rating' => 5,
            'is_favorite' => true,
        ]);
        $gayo->kurangiStok($brew1->dose_gram);

        $brew2 = BrewLog::create([
            'user_id' => $user->id,
            'bean_id' => $flores->id,
            'alat_seduh' => 'Kalita Wave',
            'grind_size' => 'Medium (24 klik)',
            'dose_gram' => 16,
            'yield_gram' => 240,
            'waktu_detik' => 165,
            'suhu_air' => 91.0,
            'tasting_notes' => 'Brown sugar, roasted hazelnut, body creamy lembut.',
            'rating' => 4,
            'is_favorite' => false,
        ]);
        $flores->kurangiStok($brew2->dose_gram);

        $brew3 = BrewLog::create([
            'user_id' => $user->id,
            'bean_id' => $halu->id,
            'alat_seduh' => 'Origami Dripper',
            'grind_size' => '21 klik',
            'dose_gram' => 14,
            'yield_gram' => 225,
            'waktu_detik' => 148,
            'suhu_air' => 93.0,
            'tasting_notes' => 'Sweet banana, strawberry jam, juicy finish.',
            'rating' => 5,
            'is_favorite' => true,
        ]);
        $halu->kurangiStok($brew3->dose_gram);
    }
}
