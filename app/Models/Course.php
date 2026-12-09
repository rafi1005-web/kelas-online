<?php

namespace App\Models;

use App\Enums\CourseStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'description',
        'instructor', 'price', 'image', 'status',
    ];

    protected function casts(): array
    {
        return ['status' => CourseStatus::class];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', CourseStatus::Published);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn ($q) => $q->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('instructor', 'like', "%{$term}%");
        }));
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? Storage::disk('public')->url($this->image)
            : 'https://placehold.co/600x400?text=Kelas';
    }

    public function getPriceLabelAttribute(): string
    {
        return $this->price > 0
            ? 'Rp '.number_format($this->price, 0, ',', '.')
            : 'Gratis';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
