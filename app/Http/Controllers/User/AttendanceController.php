<?php

namespace App\Http\Controllers\User;

use App\Exports\AttendanceRecapExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $tanggal = $request->input('tanggal', now()->toDateString());
        $kelas = $request->input('kelas', 'Semua Kelas');

        $query = Student::aktif()
            ->with(['attendances' => function ($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            }])
            ->orderBy('kelas')
            ->orderBy('nama_lengkap');

        if ($kelas !== '' && $kelas !== 'Semua Kelas') {
            $query->where('kelas', $kelas);
        }

        $students = $query->get();

        // Hitung ringkasan hari ini sesuai filter
        $summary = [
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpha' => 0,
            'belum' => 0,
        ];

        foreach ($students as $student) {
            $att = $student->attendances->first();
            if ($att && isset($summary[$att->status])) {
                $summary[$att->status]++;
            } else {
                $summary['belum']++;
            }
        }

        return view('user.attendances.index', compact('students', 'tanggal', 'kelas', 'summary'));
    }

    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        $tanggal = $request->validated('tanggal');
        $recordedBy = auth()->id();

        foreach ($request->validated('attendances') as $studentId => $item) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'tanggal' => $tanggal,
                ],
                [
                    'status' => $item['status'],
                    'keterangan' => $item['keterangan'] ?? null,
                    'recorded_by' => $recordedBy,
                ]
            );
        }

        return redirect()->route('user.attendances.index', [
            'tanggal' => $tanggal,
            'kelas' => $request->input('filter_kelas', 'Semua Kelas'),
        ])->with('success', 'Absensi siswa tanggal '.Carbon::parse($tanggal)->translatedFormat('d F Y').' berhasil disimpan.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if (empty($startDate) || empty($endDate)) {
            $bulan = (int) $request->input('bulan', now()->month);
            $tahun = (int) $request->input('tahun', now()->year);
            $date = Carbon::create($tahun, $bulan, 1);
            $startDate = $date->copy()->startOfMonth()->toDateString();
            $endDate = $date->copy()->endOfMonth()->toDateString();
        }

        $kelas = $request->input('kelas', 'Semua Kelas');
        $kelasSlug = $kelas === 'Semua Kelas' ? 'semua-kelas' : str_replace(' ', '-', strtolower($kelas));
        $filename = "rekap_absensi_{$kelasSlug}_{$startDate}_sd_{$endDate}.xlsx";

        return Excel::download(new AttendanceRecapExport($startDate, $endDate, $kelas), $filename);
    }
}
