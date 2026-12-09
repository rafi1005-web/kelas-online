@php
    // [label, nama route, pola route aktif, ikon]
    $menu = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'bi-speedometer2'],
        ['Kategori', 'admin.categories.index', 'admin.categories.*', 'bi-tags'],
        ['Kelas', 'admin.courses.index', 'admin.courses.*', 'bi-journal-text'],
        ['Pendaftar', 'admin.registrations.index', 'admin.registrations.*', 'bi-people'],
    ];
@endphp

<ul class="nav nav-pills flex-column gap-1">
    @foreach ($menu as [$label, $route, $pattern, $icon])
        <li class="nav-item">
            <a href="{{ Route::has($route) ? route($route) : '#' }}"
               class="nav-link {{ request()->routeIs($pattern) ? 'active' : 'text-white-50' }}">
                <i class="bi {{ $icon }} me-2"></i>{{ $label }}
            </a>
        </li>
    @endforeach
</ul>