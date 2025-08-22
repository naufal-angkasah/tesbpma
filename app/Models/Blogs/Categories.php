<?php

namespace App\Models\Blogs;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Categories extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'blog_categories';

    protected $fillable = [
        'uuid',
        'name',
        'description',
        'is_active',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Auto-generate UUID on creation if it doesn't exist
            if (is_null($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getDefaultImageAttribute()
    {
        $media = $this->getFirstMedia('default_image');
        if ($media) {
            return [
                'url' => $media->getUrl(),
                'name' => $media->name,
                'file_name' => $media->file_name,
                'mime_type' => $media->mime_type,
                'thumbnail_url' => $media->getUrl('thumb'),
            ];
        }
        return null;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('default_image')->singleFile();
    }

    public function registerMediaConversions(Media $media = null): void
    {
        // Define your thumbnail conversion
        $this->addMediaConversion('thumb')
            ->width(100)  // Set the desired width for the thumbnail
            ->height(100)  // Set height to null for auto height
            ->keepOriginalImageFormat()  // Preserve the original format (optional)
            ->sharpen(10);
    }
}
