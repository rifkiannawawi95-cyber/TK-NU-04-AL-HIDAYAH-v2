@extends('layouts.admin')
@section('title', 'Absensi Siswa')
@section('header', 'Absensi Harian & Rekap Excel')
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

<!-- Filter Tanggal & Kelas + Ringkasan -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <div class="lg:col-span-5 bg-white rounded-2xl p-5 border border-slate-100 shadow-xs">
        <h3 class="text-sm font-black text-slate-800 mb-3 flex items-center gap-2">
            <i class="fas fa-filter text-emerald-600"></i> Filter Absensi Harian
        </h3>
        <form method="GET" action="{{ route('user.attendances.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                       class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Kelas</label>
                <select name="kelas" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    <option value="Semua Kelas" {{ $kelas == 'Semua Kelas' ? 'selected' : '' }}>Semua Kelas</option>
                    <option value="TK A" {{ $kelas == 'TK A' ? 'selected' : '' }}>TK A</option>
                    <option value="TK B" {{ $kelas == 'TK B' ? 'selected' : '' }}>TK B</option>
                </select>
            </div>
            <div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition-colors">
                    Tampilkan
                </button>
            </div>
        </form>
    </div>

    <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white rounded-2xl p-4 border border-emerald-100 shadow-xs flex flex-col justify-center">
            <span class="text-[10px] font-black uppercase text-emerald-600">Hadir</span>
            <span class="text-2xl font-black text-slate-900 mt-1">{{ $summary['hadir'] }}</span>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-amber-100 shadow-xs flex flex-col justify-center">
            <span class="text-[10px] font-black uppercase text-amber-600">Sakit</span>
            <span class="text-2xl font-black text-slate-900 mt-1">{{ $summary['sakit'] }}</span>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-sky-100 shadow-xs flex flex-col justify-center">
            <span class="text-[10px] font-black uppercase text-sky-600">Izin</span>
            <span class="text-2xl font-black text-slate-900 mt-1">{{ $summary['izin'] }}</span>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-rose-100 shadow-xs flex flex-col justify-center">
            <span class="text-[10px] font-black uppercase text-rose-600">Alpha</span>
            <span class="text-2xl font-black text-slate-900 mt-1">{{ $summary['alpha'] }}</span>
        </div>
    </div>
</div>

<!-- Form Absensi 1-Klik -->
<form action="{{ route('user.attendances.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    @csrf
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
    <input type="hidden" name="filter_kelas" value="{{ $kelas }}">

    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/50">
        <div>
            <h3 class="text-base font-black text-slate-800">Daftar Hadir Siswa ({{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }})</h3>
            <p class="text-xs text-slate-500 mt-0.5">Klik tombol <strong>Tandai Semua Hadir</strong> lalu ubah hanya siswa yang tidak masuk.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="markAllHadir()"
                    class="inline-flex items-center gap-1.5 bg-emerald-100 hover:bg-emerald-200 text-emerald-900 font-extrabold px-4 py-2.5 rounded-xl text-xs transition-colors">
                <i class="fas fa-check-double"></i> Tandai Semua Hadir
            </button>
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-black px-5 py-2.5 rounded-xl text-xs shadow-sm transition-all">
                <i class="fas fa-save"></i> Simpan Absensi
            </button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-5 py-3 text-left text-[11px] font-black text-slate-500 uppercase">No</th>
                    <th class="px-5 py-3 text-left text-[11px] font-black text-slate-500 uppercase">Nama Siswa</th>
                    <th class="px-5 py-3 text-center text-[11px] font-black text-slate-500 uppercase">Kelas</th>
                    <th class="px-5 py-3 text-center text-[11px] font-black text-slate-500 uppercase">Status Kehadiran</th>
                    <th class="px-5 py-3 text-left text-[11px] font-black text-slate-500 uppercase">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($students as $index => $student)
                    @php
                        $existing = $student->attendances->first();
                        $currentStatus = $existing ? $existing->status : 'hadir';
                        $currentKet = $existing ? $existing->keterangan : '';
                    @endphp
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-5 py-3.5 text-xs font-bold text-slate-400">{{ $index + 1 }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-800">{{ $student->nama_lengkap }}</div>
                            <div class="text-[11px] text-slate-400">NISN: {{ $student->nisn ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-100">
                                {{ $student->kelas }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                @foreach(['hadir' => ['Hadir', 'emerald'], 'sakit' => ['Sakit', 'amber'], 'izin' => ['Izin', 'sky'], 'alpha' => ['Alpha', 'rose']] as $val => [$label, $color])
                                    <label class="cursor-pointer">
                                        <input type="radio"
                                               name="attendances[{{ $student->id }}][status]"
                                               value="{{ $val }}"
                                               class="peer sr-only status-radio-{{ $val }}"
                                               {{ $currentStatus === $val ? 'checked' : '' }}>
                                        <span class="inline-block px-3 py-1.5 rounded-xl text-xs font-extrabold border border-slate-200 text-slate-600 bg-white
                                            peer-checked:bg-{{ $color }}-600 peer-checked:text-white peer-checked:border-{{ $color }}-600 transition-all select-none">
                                            {{ $label }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <input type="text"
                                   name="attendances[{{ $student->id }}][keterangan]"
                                   value="{{ $currentKet }}"
                                   placeholder="Catatan opsional..."
                                   class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500">
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            <p class="text-sm font-bold">Belum ada siswa aktif pada filter kelas ini.</p>
                            <a href="{{ route('user.students.index') }}" class="inline-block mt-2 text-xs font-bold text-emerald-600 hover:underline">
                                + Kelola / Import Data Siswa terlebih dahulu
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($students->count() > 0)
        <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex justify-end">
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-black px-6 py-3 rounded-xl text-xs shadow transition-all">
                <i class="fas fa-save"></i> Simpan Absensi
            </button>
        </div>
    @endif
</form>

<!-- Panel Export Rekap Excel -->
<div class="bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 rounded-2xl p-6 text-white shadow-md">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <span class="inline-block px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-400 text-slate-950 mb-2">
                Laporan Bulanan / Rentang Tanggal
            </span>
            <h3 class="text-lg font-black">Export Rekap Absensi ke Excel (.xlsx)</h3>
            <p class="text-xs text-slate-300 mt-1">Unduh rekapitulasi jumlah Hadir, Sakit, Izin, Alpha, dan Persentase Kehadiran siap cetak.</p>
        </div>

        <form action="{{ route('user.attendances.export') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-[10px] font-bold uppercase text-emerald-300 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ now()->startOfMonth()->toDateString() }}" required
                       class="w-full px-3 py-2 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:ring-2 focus:ring-emerald-400">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-emerald-300 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ now()->endOfMonth()->toDateString() }}" required
                       class="w-full px-3 py-2 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:ring-2 focus:ring-emerald-400">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-emerald-300 mb-1">Kelas</label>
                <select name="kelas" class="w-full px-3 py-2 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:ring-2 focus:ring-emerald-400">
                    <option value="Semua Kelas" class="text-slate-900">Semua Kelas</option>
                    <option value="TK A" class="text-slate-900">TK A</option>
                    <option value="TK B" class="text-slate-900">TK B</option>
                </select>
            </div>
            <div>
                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-black px-4 py-2.5 rounded-xl text-xs shadow transition-all">
                    <i class="fas fa-file-excel"></i> Export Rekap Excel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function markAllHadir() {
        document.querySelectorAll('.status-radio-hadir').forEach(function(radio) {
            radio.checked = true;
        });
    }
</script>
@endsection
