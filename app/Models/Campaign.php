<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'summary',
        'description',
        'organizer_name',
        'target_amount',
        'collected_amount',
        'image',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
        'target_amount' => 'integer',
        'collected_amount' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->collected_amount / $this->target_amount) * 100));
    }

    public function getDaysLeftAttribute(): int
    {
        if (!$this->deadline) {
            return 0;
        }

        $days = (int) now()->startOfDay()->diffInDays($this->deadline->startOfDay(), false);

        return max(0, $days);
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'campaigns/')) {
            return asset('storage/' . $this->image);
        }

        return asset('landing-assets/images/' . $this->image);
    }
}
