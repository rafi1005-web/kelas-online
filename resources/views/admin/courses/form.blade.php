<x-layouts.admin :title="$course->exists ? 'Ubah Kelas' : 'Tambah Kelas'">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
                  method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @if ($course->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="title" class="form-label">Judul</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}"
                               class="form-control @error('title') is-invalid @enderror">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select id="category_id" name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $course->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="instructor" class="form-label">Instruktur</label>
                        <input type="text" id="instructor" name="instructor"
                               value="{{ old('instructor', $course->instructor) }}"
                               class="form-control @error('instructor') is-invalid @enderror">
                        @error('instructor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="price" class="form-label">Harga (Rp)</label>
                        <input type="number" id="price" name="price" min="0"
                               value="{{ old('price', $course->price ?? 0) }}"
                               class="form-control @error('price') is-invalid @enderror">
                        <div class="form-text">Isi 0 untuk kelas gratis.</div>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach (\App\Enums\CourseStatus::cases() as $status)
                                <option value="{{ $status->value }}"
                                    @selected(old('status', $course->status?->value ?? 'draft') === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $course->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="image" class="form-label">Gambar</label>
                        @if ($course->image)
                            <div class="mb-2">
                                <img src="{{ $course->image_url }}" alt="{{ $course->title }}"
                                     height="100" class="rounded">
                            </div>
                        @endif
                        <input type="file" id="image" name="image" accept="image/*"
                               class="form-control @error('image') is-invalid @enderror">
                        <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.
                            @if ($course->exists) Kosongkan jika tidak ingin mengganti gambar. @endif
                        </div>
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-link">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>