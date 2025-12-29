<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservasiStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Sudah dibatasi di middleware guard:pelanggan
        return true;
    }

    public function rules(): array
    {
        return [
            // ❌ TIDAK ADA id_pelanggan DI SINI
            'tanggal_reservasi' => ['required', 'date', 'after_or_equal:today'],
            'jam_reservasi'     => ['required', 'string'],
            'layanan'           => ['required'], // string JSON dari hidden input
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_reservasi.required' => 'Tanggal reservasi wajib diisi.',
            'tanggal_reservasi.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'jam_reservasi.required'     => 'Jam reservasi wajib dipilih.',
            'layanan.required'           => 'Pilih minimal satu layanan.',
        ];
    }
}
