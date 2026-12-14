@extends('layouts.admin')
@section('title', 'Data Siswa')
@section('header', 'Manajemen Data Siswa')
@section('content')

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl flex items-center gap-3 shadow-xs">
        <i class="fas fa-circle-check text-emerald-600 text-lg"></i>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 rounded-2xl shadow-xs">
        <ul class="list-disc list-inside text-xs font-bold space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Ringkasan Cepat -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Total Siswa Aktif</p>
            <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalAktif }}</h3>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
            <i class="fas fa-children"></i>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Kelompok TK A</p>
            <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalTkA }}</h3>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl">
            <i class="fas fa-child"></i>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Kelompok TK B</p>
            <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $totalTkB }}</h3>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
            <i class="fas fa-user-graduate"></i>
        </div>
    </div>
</div>

<!-- Panel Import Excel Massal -->
<div class="bg-gradient-to-r from-emerald-900 via-teal-900 to-emerald-950 rounded-2xl p-6 text-white mb-6 shadow-md">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-xl">
            <span class="inline-block px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-400 text-slate-950 mb-2">
                Import Praktis dari Excel
            </span>
            <h3 class="text-lg sm:text-xl font-black tracking-tight">Import Data Siswa Sekaligus</h3>
            <p class="text-xs sm:text-sm text-emerald-100/90 mt-1">
                Tidak perlu mengetik nama siswa satu per satu. Unduh template Excel, isi daftar siswa, lalu unggah kembali di sini. Jika NISN sudah ada, data otomatis diperbarui.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <a href="{{ route('user.students.template') }}"
               class="inline-flex items-center justify-center gap-2 bg-white text-emerald-950 hover:bg-emerald-50 font-extrabold px-4 py-2.5 rounded-xl text-xs shadow transition-all">
                <i class="fas fa-file-excel text-emerald-600 text-sm"></i>
                <span>Download Template Excel</span>
            </a>

            <form action="{{ route('user.students.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                @csrf
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                       class="text-xs bg-white/10 border border-white/20 rounded-xl px-3 py-2 text-white file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-400 file:text-slate-950 hover:file:bg-amber-300 cursor-pointer">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-black px-4 py-2.5 rounded-xl text-xs shadow transition-all">
                    <i class="fas fa-upload"></i>
                    <span>Import Excel</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Daftar Siswa & Filter -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h3 class="text-base font-black text-slate-800">Daftar Siswa</h3>
            <button type="button" onclick="openAddModal()"
                    class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-xs transition-all">
                <i class="fas fa-plus"></i> Tambah Siswa Satuan
            </button>
        </div>

        <form method="GET" action="{{ route('user.students.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="kelas" onchange="this.form.submit()"
                    class="text-xs font-bold border border-slate-200 rounded-xl px-3 py-2 bg-slate-50 text-slate-700 focus:ring-2 focus:ring-emerald-500">
                <option value="Semua Kelas" {{ request('kelas', 'Semua Kelas') == 'Semua Kelas' ? 'selected' : '' }}>Semua Kelas</option>
                <option value="TK A" {{ request('kelas') == 'TK A' ? 'selected' : '' }}>TK A</option>
                <option value="TK B" {{ request('kelas') == 'TK B' ? 'selected' : '' }}>TK B</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NISN / wali..."
                   class="text-xs border border-slate-200 rounded-xl px-3 py-2 w-48 sm:w-56 focus:ring-2 focus:ring-emerald-500">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors">
                Cari
            </button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-5 py-3.5 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">No</th>
                    <th class="px-5 py-3.5 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Nama Lengkap & NISN</th>
                    <th class="px-5 py-3.5 text-center text-[11px] font-black text-slate-500 uppercase tracking-wider">L/P</th>
                    <th class="px-5 py-3.5 text-center text-[11px] font-black text-slate-500 uppercase tracking-wider">Kelas</th>
                    <th class="px-5 py-3.5 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Wali & No. HP</th>
                    <th class="px-5 py-3.5 text-center text-[11px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3.5 text-center text-[11px] font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($students as $index => $student)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 text-xs font-bold text-slate-400">
                            {{ $students->firstItem() + $index }}
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-800 text-sm">{{ $student->nama_lengkap }}</div>
                            <div class="text-[11px] text-slate-400 font-medium">NISN: {{ $student->nisn ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black {{ $student->jenis_kelamin === 'L' ? 'bg-sky-50 text-sky-700' : 'bg-pink-50 text-pink-700' }}">
                                {{ $student->jenis_kelamin }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-100">
                                {{ $student->kelas }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="text-xs font-bold text-slate-700">{{ $student->nama_wali ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400">{{ $student->no_hp_wali ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            @if($student->status_aktif)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        onclick='openEditModal(@json($student))'
                                        class="w-8 h-8 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 flex items-center justify-center transition-colors"
                                        title="Edit Siswa">
                                    <i class="fas fa-pen text-xs"></i>
                                </button>
                                <form action="{{ route('user.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data siswa {{ addslashes($student->nama_lengkap) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-colors"
                                            title="Hapus Siswa">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                            <i class="fas fa-folder-open text-3xl mb-2 block text-slate-300"></i>
                            <p class="text-sm font-bold">Belum ada data siswa.</p>
                            <p class="text-xs mt-1">Silakan download template Excel lalu import data siswa, atau tambah siswa satuan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($students->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $students->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah / Edit Siswa -->
<div id="student-modal" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-800 to-teal-900 text-white px-6 py-4 flex items-center justify-between">
            <h4 id="modal-title" class="font-black text-base">Tambah Siswa Baru</h4>
            <button type="button" onclick="closeStudentModal()" class="text-white/80 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="student-form" action="{{ route('user.students.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NISN (Opsional)</label>
                    <input type="text" name="nisn" id="field-nisn" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kelas <span class="text-rose-500">*</span></label>
                    <select name="kelas" id="field-kelas" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="TK A">TK A</option>
                        <option value="TK B">TK B</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_lengkap" id="field-nama" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kelamin <span class="text-rose-500">*</span></label>
                    <select name="jenis_kelamin" id="field-jk" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Siswa</label>
                    <select name="status_aktif" id="field-status" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Wali (Opsional)</label>
                    <input type="text" name="nama_wali" id="field-wali" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. HP Wali (Opsional)</label>
                    <input type="text" name="no_hp_wali" id="field-hp" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeStudentModal()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('modal-title').textContent = 'Tambah Siswa Baru';
        document.getElementById('student-form').action = "{{ route('user.students.store') }}";
        document.getElementById('form-method').value = 'POST';
        document.getElementById('field-nisn').value = '';
        document.getElementById('field-nama').value = '';
        document.getElementById('field-jk').value = 'L';
        document.getElementById('field-kelas').value = 'TK A';
        document.getElementById('field-wali').value = '';
        document.getElementById('field-hp').value = '';
        document.getElementById('field-status').value = '1';
        document.getElementById('student-modal').classList.remove('hidden');
    }

    function openEditModal(student) {
        document.getElementById('modal-title').textContent = 'Edit Data Siswa';
        document.getElementById('student-form').action = "/user/students/" + student.id;
        document.getElementById('form-method').value = 'PUT';
        document.getElementById('field-nisn').value = student.nisn ?? '';
        document.getElementById('field-nama').value = student.nama_lengkap ?? '';
        document.getElementById('field-jk').value = student.jenis_kelamin ?? 'L';
        document.getElementById('field-kelas').value = student.kelas ?? 'TK A';
        document.getElementById('field-wali').value = student.nama_wali ?? '';
        document.getElementById('field-hp').value = student.no_hp_wali ?? '';
        document.getElementById('field-status').value = student.status_aktif ? '1' : '0';
        document.getElementById('student-modal').classList.remove('hidden');
    }

    function closeStudentModal() {
        document.getElementById('student-modal').classList.add('hidden');
    }
</script>
@endsection
