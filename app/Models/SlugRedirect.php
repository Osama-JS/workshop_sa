<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlugRedirect extends Model
{
    protected $fillable = [
        'entity_type',
        'old_slug',
        'new_slug',
        'status_code',
    ];

    protected $casts = [
        'status_code' => 'integer',
    ];

    /**
     * Record a redirect and collapse any existing redirect chains pointing to $oldSlug.
     */
    public static function record(string $entityType, string $oldSlug, string $newSlug, int $statusCode = 301): void
    {
        if ($oldSlug === $newSlug || $oldSlug === '' || $newSlug === '') {
            return;
        }

        // Remove any existing redirect where old_slug equals the new target (avoid loops)
        static::where('entity_type', $entityType)
            ->where('old_slug', $newSlug)
            ->delete();

        // Update any older redirects pointing to $oldSlug so they jump straight to $newSlug
        static::where('entity_type', $entityType)
            ->where('new_slug', $oldSlug)
            ->update(['new_slug' => $newSlug]);

        static::updateOrCreate(
            ['entity_type' => $entityType, 'old_slug' => $oldSlug],
            ['new_slug' => $newSlug, 'status_code' => $statusCode]
        );
    }
}
