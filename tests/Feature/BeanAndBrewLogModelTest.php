<?php

namespace Tests\Feature;

use App\Models\Bean;
use App\Models\BrewLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeanAndBrewLogModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_relasi_dan_perhitungan_otomatis_bean_dan_brew_log(): void
    {
        $user = User::factory()->create();

        $bean = Bean::create([
            'user_id' => $user->id,
            'nama_kopi' => 'Gayo Pantan Musara',
            'roastery' => 'Androngawi Roasters',
            'origin' => 'Aceh Gayo',
            'proses' => 'Washed',
            'roast_level' => 'Light-Medium',
            'roast_date' => now()->subDays(10)->toDateString(),
            'berat_awal_gram' => 250,
            'sisa_gram' => 250,
            'status' => 'aktif',
        ]);

        $brewLog = BrewLog::create([
            'user_id' => $user->id,
            'bean_id' => $bean->id,
            'alat_seduh' => 'V60',
            'grind_size' => '22 klik',
            'dose_gram' => 15,
            'yield_gram' => 250,
            'waktu_detik' => 155,
            'suhu_air' => 92.5,
            'tasting_notes' => 'Jasmine, peach, clean finish',
            'rating' => 5,
            'is_favorite' => true,
        ]);

        $bean->kurangiStok($brewLog->dose_gram);
        $bean->refresh();

        $this->assertEquals(10, $bean->umur_degassing_hari);
        $this->assertEquals('Peak / Siap seduh', $bean->degassing_label);
        $this->assertEquals(235.0, $bean->sisa_gram);
        $this->assertEquals('aktif', $bean->status);
        $this->assertEquals('1:16.7', $brewLog->brew_ratio);
        $this->assertEquals('02:35', $brewLog->waktu_format);
        $this->assertTrue($user->beans->contains($bean));
        $this->assertTrue($bean->brewLogs->contains($brewLog));
    }
}
