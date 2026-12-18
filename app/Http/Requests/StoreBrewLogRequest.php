<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBrewLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bean_id' => [
                'required',
                'integer',
                Rule::exists('beans', 'id')->where(fn ($q) => $q->where('user_id', $this->user()->id)),
            ],
            'alat_seduh' => ['required', 'string', 'max:100'],
            'grind_size' => ['required', 'string', 'max:100'],
            'dose_gram' => ['required', 'numeric', 'min:0.5', 'max:500'],
            'yield_gram' => ['required', 'numeric', 'min:1', 'max:5000'],
            'waktu_detik' => ['required', 'integer', 'min:5', 'max:3600'],
            'suhu_air' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tasting_notes' => ['nullable', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'is_favorite' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'bean_id.required' => 'Biji kopi wajib dipilih.',
            'bean_id.exists' => 'Biji kopi yang dipilih tidak ditemukan di stok Anda.',
            'alat_seduh.required' => 'Alat seduh wajib diisi.',
            'grind_size.required' => 'Ukuran gilingan (grind size) wajib diisi.',
            'dose_gram.required' => 'Dosis kopi (gram) wajib diisi.',
            'yield_gram.required' => 'Hasil seduhan / yield (gram) wajib diisi.',
            'waktu_detik.required' => 'Waktu seduh (detik) wajib diisi.',
            'rating.required' => 'Rating rasa wajib dipilih.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
        ];
    }
}
