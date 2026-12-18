<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kopi' => ['required', 'string', 'max:150'],
            'roastery' => ['required', 'string', 'max:150'],
            'origin' => ['nullable', 'string', 'max:150'],
            'proses' => ['nullable', 'string', 'max:100'],
            'roast_level' => ['required', 'string', 'max:50'],
            'roast_date' => ['required', 'date', 'before_or_equal:today'],
            'berat_awal_gram' => ['required', 'numeric', 'min:1', 'max:100000'],
            'sisa_gram' => ['nullable', 'numeric', 'min:0', 'lte:berat_awal_gram'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kopi.required' => 'Nama kopi wajib diisi.',
            'roastery.required' => 'Nama roastery wajib diisi.',
            'roast_level.required' => 'Tingkat sangrai (roast level) wajib dipilih.',
            'roast_date.required' => 'Tanggal sangrai wajib diisi.',
            'roast_date.before_or_equal' => 'Tanggal sangrai tidak boleh melebihi hari ini.',
            'berat_awal_gram.required' => 'Berat awal wajib diisi.',
            'berat_awal_gram.min' => 'Berat awal minimal 1 gram.',
            'sisa_gram.lte' => 'Sisa gram tidak boleh melebihi berat awal.',
        ];
    }
}
