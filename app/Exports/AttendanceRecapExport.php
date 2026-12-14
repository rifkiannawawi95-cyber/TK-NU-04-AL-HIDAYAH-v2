<?php

namespace App\Exports;

use App\Models\Student;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AttendanceRecapExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping
{
    protected string $startDate;

    protected string $endDate;

    protected ?string $kelas;

    protected int $rowNumber = 0;

    public function __construct(string $startDate, string $endDate, ?string $kelas = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->kelas = $kelas;
    }

    public function collection()
    {
        $query = Student::aktif()
            ->with(['attendances' => function ($q) {
                $q->whereBetween('tanggal', [$this->startDate, $this->endDate]);
            }])
            ->orderBy('kelas')
            ->orderBy('nama_lengkap');

        if (! empty($this->kelas) && $this->kelas !== 'Semua Kelas') {
            $query->where('kelas', $this->kelas);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NISN',
            'Nama Siswa',
            'Kelas',
            'Hadir',
            'Sakit',
            'Izin',
            'Alpha',
            'Persentase Kehadiran (%)',
        ];
    }

    public function map($student): array
    {
        $this->rowNumber++;

        $hadir = $student->attendances->where('status', 'hadir')->count();
        $sakit = $student->attendances->where('status', 'sakit')->count();
        $izin = $student->attendances->where('status', 'izin')->count();
        $alpha = $student->attendances->where('status', 'alpha')->count();

        $totalPertemuan = $hadir + $sakit + $izin + $alpha;
        $persentase = $totalPertemuan > 0 ? round(($hadir / $totalPertemuan) * 100, 1).'%' : '0%';

        return [
            $this->rowNumber,
            $student->nisn ?? '-',
            $student->nama_lengkap,
            $student->kelas,
            $hadir,
            $sakit,
            $izin,
            $alpha,
            $persentase,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Sisipkan 3 baris di atas untuk Judul Header Sekolah
                $sheet->insertNewRowBefore(1, 3);

                $periode = Carbon::parse($this->startDate)->translatedFormat('d M Y')
                    .' s/d '.Carbon::parse($this->endDate)->translatedFormat('d M Y');
                $kelasLabel = ! empty($this->kelas) ? $this->kelas : 'Semua Kelas';

                $sheet->setCellValue('A1', 'REKAP ABSENSI SISWA TK NU 04 AL-HIDAYAH');
                $sheet->setCellValue('A2', "Periode: {$periode} | Kelas: {$kelasLabel}");

                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('A2:I2');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '064E3B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '475569']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Styling header tabel di baris 4
                $sheet->getStyle('A4:I4')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '064E3B']],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D1FAE5'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $lastRow = $sheet->getHighestRow();
                $sheet->getStyle("A4:I{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CBD5E1'],
                        ],
                    ],
                ]);

                // Rata tengah untuk kolom angka & No
                if ($lastRow >= 5) {
                    $sheet->getStyle("A5:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D5:I{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            },
        ];
    }
}
