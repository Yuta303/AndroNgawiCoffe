<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BrewLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bean_id',
        'alat_seduh',
        'grind_size',
        'dose_gram',
        'yield_gram',
        'waktu_detik',
        'suhu_air',
        'tasting_notes',
        'rating',
        'is_favorite',
        'is_public',
        'image_path',
    ];

    protected $appends = [
        'brew_ratio',
        'waktu_format',
    ];

    protected function casts(): array
    {
        return [
            'dose_gram' => 'float',
            'yield_gram' => 'float',
            'waktu_detik' => 'integer',
            'suhu_air' => 'float',
            'rating' => 'integer',
            'is_favorite' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bean(): BelongsTo
    {
        return $this->belongsTo(Bean::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(BrewLogReaction::class);
    }

    /**
     * Menghitung rasio seduh otomatis (contoh: 1:16.7 atau 1:2).
     */
    public function getBrewRatioAttribute(): string
    {
        if (! $this->dose_gram || $this->dose_gram <= 0) {
            return '-';
        }

        $ratio = round($this->yield_gram / $this->dose_gram, 1);
        $formatted = fmod($ratio, 1.0) == 0.0
            ? (string) (int) $ratio
            : number_format($ratio, 1, '.', '');

        return '1:'.$formatted;
    }

    /**
     * Format durasi seduh dari detik ke mm:ss (contoh: 150 -> 02:30).
     */
    public function getWaktuFormatAttribute(): string
    {
        $minutes = intdiv((int) $this->waktu_detik, 60);
        $seconds = (int) $this->waktu_detik % 60;

        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}
