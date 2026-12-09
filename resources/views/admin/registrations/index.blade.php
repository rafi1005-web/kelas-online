<x-layouts.admin title="Pendaftar">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Cari nama atau email">
        </div>
        <div class="col-md-3">
            <select name="course" class="form-select">
                <option value="">Semua kelas</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(request('course') == $course->id)>
                        {{ $course->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Enums\RegistrationStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-outline-primary flex-grow-1"><i class="bi bi-search"></i></button>
            @if (request()->hasAny(['q', 'course', 'status']))
                <a href="{{ route('admin.registrations.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="text-muted small">Total: {{ $registrations->total() }} pendaftar</div>
        <a href="{{ route('admin.registrations.export', request()->query()) }}" class="btn btn-sm btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Ekspor CSV
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>{{ $registration->name }}</td>
                            <td>{{ $registration->email }}</td>
                            <td>{{ $registration->phone }}</td>
                            <td>{{ $registration->course->title }}</td>
                            <td>
                                <span class="badge text-bg-{{ $registration->status->badge() }}">
                                    {{ $registration->status->label() }}
                                </span>
                            </td>
                            <td class="text-nowrap">{{ $registration->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.registrations.update', $registration) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm"
                                            style="min-width: 120px;" onchange="this.form.submit()">
                                        @foreach (\App\Enums\RegistrationStatus::cases() as $status)
                                            <option value="{{ $status->value }}"
                                                @selected($registration->status === $status)>
                                                {{ $status->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada pendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $registrations->links() }}</div>
</x-layouts.admin>