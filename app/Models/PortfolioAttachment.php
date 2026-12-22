<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'portfolio_id',
        'file_path',
        'file_name',
        'alt_ar',
        'alt_en',
        'media_type',
        'file_size',
        'sort_order',
    ];

    public function portfolio()
    {
        return $this->belongsTo(Portfolio::class);
    }

    public function getAltAttribute(): string
    {
        $alt = app()->getLocale() === 'ar'
            ? ($this->alt_ar ?: $this->portfolio?->image_alt)
            : ($this->alt_en ?: $this->alt_ar ?: $this->portfolio?->image_alt);
        return (string) ($alt ?: '');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }
}
