<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements SkipsEmptyRows, ToModel, WithHeadingRow
{
    public int $importedCount = 0;

    public int $updatedCount = 0;

    public function model(array $row): ?Student
    {
        $nama = trim((string) ($row['nama_lengkap'] ?? ''));

        if ($nama === '') {
            return null;
        }

        $nisn = isset($row['nisn']) ? trim((string) $row['nisn']) : null;
        $nisn = $nisn !== '' ? $nisn : null;

        $jkRaw = strtoupper(trim((string) ($row['jenis_kelamin'] ?? 'L')));
        $jenisKelamin = str_starts_with($jkRaw, 'P') ? 'P' : 'L';

        $kelas = trim((string) ($row['kelas'] ?? 'TK A'));
        if ($kelas === '') {
            $kelas = 'TK A';
        }

        $data = [
            'nama_lengkap' => $nama,
            'jenis_kelamin' => $jenisKelamin,
            'kelas' => $kelas,
            'nama_wali' => isset($row['nama_wali']) && trim((string) $row['nama_wali']) !== '' ? trim((string) $row['nama_wali']) : null,
            'no_hp_wali' => isset($row['no_hp_wali']) && trim((string) $row['no_hp_wali']) !== '' ? trim((string) $row['no_hp_wali']) : null,
            'status_aktif' => true,
        ];

        if ($nisn !== null) {
            $existing = Student::where('nisn', $nisn)->first();
            if ($existing) {
                $existing->update($data);
                $this->updatedCount++;

                return null;
            }

            $data['nisn'] = $nisn;
        }

        $this->importedCount++;

        return new Student($data);
    }
}
