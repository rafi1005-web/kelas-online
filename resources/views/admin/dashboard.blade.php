<x-layouts.admin title="Dashboard">
    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-journal-text fs-1 text-primary me-3"></i>
                    <div>
                        <div class="text-muted small">Jumlah Kelas</div>
                        <div class="fs-3 fw-bold">{{ $courseCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-people fs-1 text-success me-3"></i>
                    <div>
                        <div class="text-muted small">Jumlah Pendaftar</div>
                        <div class="fs-3 fw-bold">{{ $registrationCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">5 Pendaftar Terbaru</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestRegistrations as $registration)
                        <tr>
                            <td>{{ $registration->name }}</td>
                            <td>{{ $registration->email }}</td>
                            <td>{{ $registration->course->title }}</td>
                            <td>
                                <span class="badge text-bg-{{ $registration->status->badge() }}">
                                    {{ $registration->status->label() }}
                                </span>
                            </td>
                            <td>{{ $registration->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada pendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>