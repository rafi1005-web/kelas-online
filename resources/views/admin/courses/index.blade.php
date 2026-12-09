<x-layouts.admin title="Kelas">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Cari judul atau instruktur" style="max-width: 260px;">
            <select name="category" class="form-select" style="max-width: 200px;">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            @if (request()->hasAny(['q', 'category']))
                <a href="{{ route('admin.courses.index') }}" class="btn btn-link">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kelas
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Instruktur</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-center">Pendaftar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <img src="{{ $course->image_url }}" alt="{{ $course->title }}"
                                     width="64" height="44" class="rounded object-fit-cover">
                            </td>
                            <td>{{ $course->title }}</td>
                            <td>{{ $course->category->name }}</td>
                            <td>{{ $course->instructor }}</td>
                            <td>{{ $course->price_label }}</td>
                            <td>
                                <span class="badge text-bg-{{ $course->status->badge() }}">
                                    {{ $course->status->label() }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.registrations.index', ['course' => $course->id]) }}"
                                   class="text-decoration-none" title="Lihat pendaftar">
                                    {{ $course->registrations_count }}
                                </a>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.courses.edit', $course) }}"
                                   class="btn btn-sm btn-outline-primary" title="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <x-delete-button :action="route('admin.courses.destroy', $course)"
                                                 message="Yakin ingin menghapus kelas ini beserta pendaftarnya?" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada kelas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $courses->links() }}</div>
</x-layouts.admin>