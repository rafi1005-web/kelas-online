@props(['course'])

<div class="card h-100 border-0 shadow-sm">
    <img src="{{ $course->image_url }}" alt="{{ $course->title }}"
         class="card-img-top object-fit-cover" style="height: 180px;">
    <div class="card-body d-flex flex-column">
        <span class="badge text-bg-light align-self-start mb-2">{{ $course->category->name }}</span>
        <h3 class="h6">{{ $course->title }}</h3>
        <p class="text-muted small mb-2">
            <i class="bi bi-person-video3 me-1"></i>{{ $course->instructor }}
        </p>
        <p class="small text-muted">{{ \Illuminate\Support\Str::limit($course->description, 90) }}</p>
        <div class="mt-auto d-flex justify-content-between align-items-center">
            <strong class="{{ $course->price > 0 ? '' : 'text-success' }}">{{ $course->price_label }}</strong>
            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-primary">Detail</a>
        </div>
    </div>
</div>