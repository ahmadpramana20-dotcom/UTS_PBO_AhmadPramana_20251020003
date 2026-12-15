<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // sementara true sebelum modul Authentication
    }

    /** Rapikan input (hapus spasi berlebih) sebelum divalidasi. */
    protected function prepareForValidation(): void
    {
        foreach (['nama', 'lokasi', 'pelapor'] as $field) {
            if ($this->has($field)) {
                $this->merge([$field => trim((string) $this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'nama'      => ['required', 'string', 'max:100'],
            'kategori'  => ['required', 'exists:categories,name'],
            'lokasi'    => ['required', 'string', 'max:100'],
            'jumlah'    => ['required', 'integer', 'min:0', 'max:99'],
            'kondisi'   => ['required', 'in:baru,diproses,selesai'],
            'pelapor'   => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:500'],
            'sensitif'  => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'    => ':attribute wajib diisi.',
            'integer'     => ':attribute harus berupa angka bulat.',
            'in'          => ':attribute yang dipilih tidak valid.',
            'exists'      => ':attribute yang dipilih tidak valid.',
            'min.numeric' => ':attribute tidak boleh kurang dari :min.',
            'max.numeric' => ':attribute tidak boleh lebih dari :max.',
            'max.string'  => ':attribute maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama'      => 'Nama laporan',
            'kategori'  => 'Kategori',
            'lokasi'    => 'Lokasi',
            'jumlah'    => 'Jumlah bukti',
            'kondisi'   => 'Kondisi',
            'pelapor'   => 'Nama pelapor',
            'deskripsi' => 'Deskripsi',
        ];
    }
}