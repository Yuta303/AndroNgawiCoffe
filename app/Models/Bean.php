<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bean extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_kopi',
        'roastery',
        'origin',
        'proses',
        'roast_level',
        'roast_date',
        'berat_awal_gram',
        'sisa_gram',
        'status',
    ];

    protected $appends = [
        'umur_degassing_hari',
        'degassing_label',
    ];

    protected function casts(): array
    {
        return [
            'roast_date' => 'date',
            'berat_awal_gram' => 'float',
            'sisa_gram' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function brewLogs(): HasMany
    {
        return $this->hasMany(BrewLog::class);
    }

    /**
     * Menghitung umur degassing (hari sejak roast_date).
     */
    public function getUmurDegassingHariAttribute(): ?int
    {
        if (! $this->roast_date) {
            return null;
        }

        $days = (int) $this->roast_date->startOfDay()->diffInDays(now()->startOfDay(), false);

        return max(0, $days);
    }

    /**
     * Label status fase degassing berdasarkan umur roasting.
     */
    public function getDegassingLabelAttribute(): string
    {
        $days = $this->umur_degassing_hari;

        if ($days === null) {
            return '-';
        }

        if ($days < 4) {
            return 'Masih degassing';
        }

        if ($days <= 14) {
            return 'Peak / Siap seduh';
        }

        if ($days <= 30) {
            return 'Stabil';
        }

        return 'Mulai aging';
    }

    /**
     * Kurangi stok biji kopi dan perbarui status otomatis.
     */
    public function kurangiStok(float $gram): void
    {
        $sisaBaru = max(0, round($this->sisa_gram - $gram, 2));
        $this->sisa_gram = $sisaBaru;
        $this->status = $sisaBaru <= 0 ? 'habis' : 'aktif';
        $this->save();
    }

    /**
     * Kembalikan stok biji kopi (misal saat log seduh diubah/dihapus).
     */
    public function kembalikanStok(float $gram): void
    {
        $sisaBaru = min($this->berat_awal_gram, round($this->sisa_gram + $gram, 2));
        $this->sisa_gram = max(0, $sisaBaru);
        $this->status = $this->sisa_gram <= 0 ? 'habis' : 'aktif';
        $this->save();
    }
}
