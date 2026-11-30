@extends('layouts.master')

@section('title', 'Jadwal Sesi - ' . $training->nama_pelatihan)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('trainings.index') }}">Pelatihan</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('trainings.manage', $training->id) }}">Kelola</a></li>
                    <li class="breadcrumb-item active">Jadwal Sesi</li>
                </ol>
            </nav>
            <h4 class="fw-bold mb-1">Manajemen Jadwal Sesi & Jendela Presensi</h4>
            <p class="text-muted mb-0 small">
                {{ $training->nama_pelatihan }} • Angkatan {{ $training->angkatan }} ({{ $training->bidang }})
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('trainings.manage', $training->id) }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#createScheduleModal">
                <i class="bx bx-plus me-1"></i> Tambah Jadwal Sesi
            </button>
        </div>
    </div>

    <!-- Alert Sukses -->
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center border-0 shadow-sm mb-4" role="alert">
            <i class="bx bx-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Alert Validasi Error -->
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
            <div class="fw-bold mb-1"><i class="bx bx-error-circle me-1"></i> Terdapat kesalahan input:</div>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabel Jadwal -->
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Daftar Sesi Harian</h5>
            <span class="badge bg-label-info">Zona Waktu Acuan: WIB</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu Sesi</th>
                        <th>Materi / Kegiatan</th>
                        <th>PIC / Pengajar</th>
                        <th>Lokasi / Link</th>
                        <th>Jendela Presensi (WIB)</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $schedule)
                        <tr>
                            <td class="fw-semibold">
                                {{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('d M Y') }}
                            </td>
                            <td>
                                <span class="badge bg-label-primary">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </span>
                            </td>
                            <td class="text-wrap" style="min-width: 200px;">{{ $schedule->activity }}</td>
                            <td>{{ $schedule->pic }}</td>
                            <td class="text-wrap" style="max-width: 180px;">
                                @if($schedule->location)
                                    @if(str_starts_with($schedule->location, 'http'))
                                        <a href="{{ $schedule->location }}" target="_blank" class="text-primary small">
                                            <i class="bx bx-link-external me-1"></i>Tautan Meeting
                                        </a>
                                    @else
                                        <span class="small">{{ $schedule->location }}</span>
                                    @endif
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($schedule->attendance_open && $schedule->attendance_close)
                                    <span class="badge bg-label-success">
                                        <i class="bx bx-time-five me-1"></i>
                                        {{ \Carbon\Carbon::parse($schedule->attendance_open)->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($schedule->attendance_close)->format('H:i') }} WIB
                                    </span>
                                @else
                                    <span class="badge bg-label-secondary">Belum diatur</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-icon btn-outline-warning me-1"
                                        data-bs-toggle="modal" data-bs-target="#editScheduleModal{{ $schedule->id }}" title="Edit">
                                    <i class="bx bx-edit-alt"></i>
                                </button>
                                <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus jadwal sesi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Hapus">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Jadwal -->
                        <div class="modal fade" id="editScheduleModal{{ $schedule->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <form action="{{ route('schedules.update', $schedule->id) }}" method="POST" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Jadwal Sesi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Tanggal Sesi <span class="text-danger">*</span></label>
                                            <input type="date" name="date" class="form-control" value="{{ $schedule->date }}" required>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                                <input type="time" name="start_time" class="form-control"
                                                       value="{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                                <input type="time" name="end_time" class="form-control"
                                                       value="{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Materi / Kegiatan <span class="text-danger">*</span></label>
                                            <input type="text" name="activity" class="form-control" value="{{ $schedule->activity }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">PIC / Narasumber <span class="text-danger">*</span></label>
                                            <input type="text" name="pic" class="form-control" value="{{ $schedule->pic }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Lokasi Ruangan / Link Zoom</label>
                                            <input type="text" name="location" class="form-control" value="{{ $schedule->location }}"
                                                   placeholder="Contoh: Ruang Kelas A atau https://zoom.us/...">
                                        </div>
                                        <hr class="my-3">
                                        <p class="small fw-bold text-primary mb-2">Pengaturan Jendela Waktu Presensi (WIB)</p>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label class="form-label">Buka Presensi</label>
                                                <input type="time" name="attendance_open" class="form-control"
                                                       value="{{ $schedule->attendance_open ? \Carbon\Carbon::parse($schedule->attendance_open)->format('H:i') : '' }}">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Tutup Presensi</label>
                                                <input type="time" name="attendance_close" class="form-control"
                                                       value="{{ $schedule->attendance_close ? \Carbon\Carbon::parse($schedule->attendance_close)->format('H:i') : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bx bx-calendar-x fs-1 d-block mb-2"></i>
                                Belum ada jadwal sesi untuk pelatihan ini. Klik <strong>Tambah Jadwal Sesi</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="createScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('schedules.store', $training->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Jadwal Sesi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Tanggal Sesi <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', $training->tgl_mulai) }}" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                        <input type="time" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                        <input type="time" name="end_time" class="form-control" value="{{ old('end_time') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Materi / Kegiatan <span class="text-danger">*</span></label>
                    <input type="text" name="activity" class="form-control" value="{{ old('activity') }}"
                           placeholder="Contoh: Pembukaan & Kebijakan Pelatihan" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">PIC / Narasumber <span class="text-danger">*</span></label>
                    <input type="text" name="pic" class="form-control" value="{{ old('pic') }}"
                           placeholder="Nama pengajar / widyaiswara" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Lokasi Ruangan / Link Zoom</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location') }}"
                           placeholder="Contoh: Aula Utama atau https://zoom.us/...">
                </div>
                <hr class="my-3">
                <p class="small fw-bold text-primary mb-2">Pengaturan Jendela Waktu Presensi (WIB)</p>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">Buka Presensi</label>
                        <input type="time" name="attendance_open" class="form-control" value="{{ old('attendance_open') }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Tutup Presensi</label>
                        <input type="time" name="attendance_close" class="form-control" value="{{ old('attendance_close') }}">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
@endsection