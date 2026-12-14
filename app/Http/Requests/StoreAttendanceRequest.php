<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'attendances' => ['required', 'array', 'min:1'],
            'attendances.*.status' => ['required', 'in:hadir,sakit,izin,alpha'],
            'attendances.*.keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal absensi wajib diisi.',
            'attendances.required' => 'Data absensi siswa tidak boleh kosong.',
            'attendances.*.status.in' => 'Status kehadiran harus hadir, sakit, izin, atau alpha.',
        ];
    }
}
