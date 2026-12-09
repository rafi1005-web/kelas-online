<x-layouts.landing :title="$course->title">
    <div class="container py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}#kelas">Kelas</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $course->title }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <img src="{{ $course->image_url }}" alt="{{ $course->title }}"
                     class="w-100 rounded mb-3 object-fit-cover" style="max-height: 360px;">
                <span class="badge text-bg-primary mb-2">{{ $course->category->name }}</span>
                <h1 class="h3">{{ $course->title }}</h1>
                <p class="text-muted">
                    <i class="bi bi-person-video3 me-1"></i>Instruktur: {{ $course->instructor }}
                </p>
                <hr>
                <h2 class="h5">Deskripsi</h2>
                <p>{!! nl2br(e($course->description)) !!}</p>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm" id="daftar">
                    <div class="card-body">
                        <div class="fs-4 fw-bold {{ $course->price > 0 ? '' : 'text-success' }}">
                            {{ $course->price_label }}
                        </div>
                        <hr>
                        <h2 class="h6">Daftar Kelas Ini</h2>

                        <form action="{{ route('courses.register', $course) }}" method="POST" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <button class="btn btn-primary w-100">Daftar Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any() || session('success'))
        <script>
            document.getElementById('daftar').scrollIntoView({ behavior: 'smooth', block: 'center' });
        </script>
    @endif
</x-layouts.landing>