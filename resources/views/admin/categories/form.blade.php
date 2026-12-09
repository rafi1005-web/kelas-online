<x-layouts.admin :title="$category->exists ? 'Ubah Kategori' : 'Tambah Kategori'">
    <div class="card border-0 shadow-sm" style="max-width: 600px;">
        <div class="card-body">
            <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                  method="POST" novalidate>
                @csrf
                @if ($category->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                           class="form-control @error('name') is-invalid @enderror" autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('slug')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
</x-layouts.admin>