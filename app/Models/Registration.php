<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = ['course_id', 'name', 'email', 'phone', 'status'];

    protected function casts(): array
    {
        return ['status' => RegistrationStatus::class];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
