<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Models\Blog;                // ← add this

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        // slug is set automatically
    ];

    // Bind route-model using slug:
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });

        static::updating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
}
