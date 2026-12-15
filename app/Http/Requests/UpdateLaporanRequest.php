<?php

namespace App\Http\Requests;

/**
 * Aturan update sama dengan store karena kode laporan dibuat otomatis
 * dan tidak bisa diubah. Jika kelak kode boleh diedit, override rules()
 * dan pakai Rule::unique('laporans', 'kode')->ignore(...).
 */
class UpdateLaporanRequest extends StoreLaporanRequest
{
}