<x-layouts.landing title="Beranda">
    <section class="bg-primary text-white py-5">
        <div class="container py-4 text-center">
            <h1 class="display-5 fw-bold">Belajar Teknologi, Kapan Saja</h1>
            <p class="lead">Daftar kelas online pilihan dari instruktur berpengalaman.</p>
            <a href="#kelas" class="btn btn-light btn-lg">Lihat Kelas</a>
        </div>
    </section>

    <section id="kelas" class="container py-5">
        <h2 class="h4 mb-3">Daftar Kelas</h2>

        <form method="GET" action="{{ route('home') }}#kelas" class="row g-2 mb-4">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari judul atau instruktur">
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1"><i class="bi bi-search me-1"></i>Cari</button>
                @if (request()->hasAny(['q', 'kategori']))
                    <a href="{{ route('home') }}#kelas" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        @if ($courses->count())
            <div class="row g-4">
                @foreach ($courses as $course)
                    <div class="col-12 col-md-6 col-lg-4">
                        <x-course-card :course="$course" />
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-5">
                <i class="bi bi-search fs-1"></i>
                <p class="mt-2">Tidak ada kelas yang cocok dengan pencarian Anda.</p>
            </div>
        @endif

        <div class="mt-4">{{ $courses->links() }}</div>
    </section>

    <section id="kontak" class="bg-light py-5">
        <div class="container">
            <h2 class="h4 mb-4">Hubungi Kami</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <i class="bi bi-envelope fs-3 text-primary"></i>
                    <div class="fw-semibold mt-2">Email</div>
                    <div class="text-muted">info@kelasonline.test</div>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-whatsapp fs-3 text-primary"></i>
                    <div class="fw-semibold mt-2">WhatsApp</div>
                    <div class="text-muted">+62 812-0000-0000</div>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-geo-alt fs-3 text-primary"></i>
                    <div class="fw-semibold mt-2">Alamat</div>
                    <div class="text-muted">Jl. Contoh No. 1, Padang, Sumatera Barat</div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.landing>