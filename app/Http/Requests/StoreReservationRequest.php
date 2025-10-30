<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    /**
     * Tentukan apakah user diizinkan membuat reservasi.
     */
    public function authorize(): bool
    {
        // ✅ Cek permission berdasarkan Spatie
        // Admin / Petugas → reservation.create.reservations
        // Anggota → reservation.create.own_reservations
        return $this->user()?->can('reservation.create.reservations')
            || $this->user()?->can('reservation.create.own_reservations');
    }

    /**
     * Aturan validasi input.
     */
    public function rules(): array
    {
        return [
            'member_id' => ['required', 'exists:members,id'],
            'book_item_id' => ['required', 'exists:book_items,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan error kustom (optional tapi direkomendasikan).
     */
    public function messages(): array
    {
        return [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota tidak ditemukan.',
            'book_item_id.required' => 'Buku wajib dipilih.',
            'book_item_id.exists' => 'Item buku tidak valid.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }
}
