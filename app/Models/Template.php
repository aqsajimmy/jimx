<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Template extends Model
{
    use HasFactory;
    protected $table = 'templates';
    protected $guarded = [];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function author()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get array of all gallery images for preview.
     */
    public function getGalleryImagesAttribute(): array
    {
        if (is_array($this->gallery) && count($this->gallery) > 0) {
            return $this->gallery;
        }

        if ($this->image) {
            return [$this->image];
        }

        return [
            'https://placehold.co/800x500/4f46e5/ffffff?text=Preview+1',
            'https://placehold.co/800x500/0284c7/ffffff?text=Preview+2',
            'https://placehold.co/800x500/10b981/ffffff?text=Preview+3',
        ];
    }
}
