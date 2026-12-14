<?php

namespace App\Http\Controllers\User;

use App\Exports\StudentTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImportStudentRequest;
use App\Http\Requests\StudentRequest;
use App\Imports\StudentsImport;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::query();

        if ($request->filled('kelas') && $request->kelas !== 'Semua Kelas') {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%")
                    ->orWhere('nama_wali', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        $totalAktif = Student::aktif()->count();
        $totalTkA = Student::aktif()->where('kelas', 'TK A')->count();
        $totalTkB = Student::aktif()->where('kelas', 'TK B')->count();

        return view('user.students.index', compact('students', 'totalAktif', 'totalTkA', 'totalTkB'));
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status_aktif'] = $request->boolean('status_aktif', true);

        Student::create($data);

        return redirect()->route('user.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $data = $request->validated();
        $data['status_aktif'] = $request->boolean('status_aktif', true);

        $student->update($data);

        return redirect()->route('user.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('user.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function downloadTemplate(): BinaryFileResponse
    {
        return Excel::download(new StudentTemplateExport, 'template_siswa.xlsx');
    }

    public function import(ImportStudentRequest $request): RedirectResponse
    {
        $import = new StudentsImport;
        Excel::import($import, $request->file('file'));

        return redirect()->route('user.students.index')
            ->with('success', "Import selesai: {$import->importedCount} siswa baru ditambahkan, {$import->updatedCount} siswa diperbarui.");
    }
}
