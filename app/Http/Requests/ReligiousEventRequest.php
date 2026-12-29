<?php

namespace App\Http\Requests;

use App\Models\ReligiousEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReligiousEventRequest extends FormRequest
{
    /**
     * Hanya pengguna terautentikasi (admin) yang diizinkan mengirim form ini.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan validasi data agenda kajian & kegiatan keagamaan.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'speaker' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'status' => [
                'required',
                Rule::in([
                    ReligiousEvent::STATUS_UPCOMING,
                    ReligiousEvent::STATUS_ONGOING,
                    ReligiousEvent::STATUS_COMPLETED,
                ]),
            ],
        ];
    }

    /**
     * Label atribut dalam Bahasa Indonesia untuk pesan error validasi.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul kajian',
            'speaker' => 'pemateri',
            'category' => 'kategori',
            'event_date' => 'tanggal pelaksanaan',
            'start_time' => 'jam mulai',
            'location' => 'lokasi',
            'description' => 'deskripsi kegiatan',
            'status' => 'status kegiatan',
        ];
    }

    /**
     * Pesan validasi kustom dalam Bahasa Indonesia formal.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'max' => 'Kolom :attribute tidak boleh lebih dari :max karakter.',
            'min' => 'Kolom :attribute minimal terdiri dari :min karakter.',
            'date' => 'Format :attribute tidak valid.',
            'date_format' => 'Format :attribute harus HH:MM (contoh: 09:00).',
            'in' => 'Pilihan :attribute tidak valid.',
        ];
    }
}
