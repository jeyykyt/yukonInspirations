<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'name',
        'location',
        'description',
        'excerpt',
        'meta_description',
        'image_path',
        'first_image_path',
        'second_image_path',
        'category_id',
        'highlighted',
        'priority',
        'visible',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'visible'      => 'boolean',
    ];

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
