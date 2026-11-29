<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Override;

class ImpactStory extends Model
{
    protected $fillable = [
        'type',
        'title',
        'image',
        'short_description',
        'coming_date',
        'is_visible',
        'sort_order'
    ];

    protected $casts = [
        'coming_date' => "date",
        'is_visible' => 'boolean'
    ];

    #[Override]
    protected static function booted() : void
    {
        static::updated(function (ImpactStory $story) {
            if (! $story->wasChanged('image')) {
                return;
            }

            $oldImage = $story->getOriginal('image');

            if ($oldImage &&
                $oldImage !== $story->image
            ) {
                Storage::disk('public')->delete($oldImage);
            }
        });

        static::deleted(function (ImpactStory $story) {
            if ($story->image) {
                Storage::disk('public')->delete($story->image);
            }
        });
    }
}
