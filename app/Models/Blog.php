<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title','slug','name','location','description','excerpt',
        'meta_title','meta_description',
        'image_path','hero_alt',
        'first_image_path','second_image_path',
        'category_id','highlighted','priority','visible','published_at',
        'seo_primary_keywords','seo_secondary_keywords','seo_longtail_phrases','seo_local_keywords',

        'hero_alt','hero_mobile_image_path','hero_pos_x','hero_pos_y','hero_overlay',
        'hero_h_desktop','hero_h_mobile','hero_h_align','hero_v_align','hero_text_color',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'highlighted'  => 'bool',
        'visible'      => 'bool',
        'seo_primary_keywords'   => 'array',
        'seo_secondary_keywords' => 'array',
        'seo_longtail_phrases'   => 'array',
        'seo_local_keywords'     => 'array',


        'hero_pos_x' => 'float',
        'hero_pos_y' => 'float',
        'hero_overlay' => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(BlogImage::class)->orderBy('sort_order');
    }

    public function allSeoKeywords(): array
    {
        return array_values(array_filter(array_unique(array_merge(
            $this->seo_primary_keywords   ?? [],
            $this->seo_secondary_keywords ?? [],
            $this->seo_longtail_phrases   ?? [],
            $this->seo_local_keywords     ?? [],
        ))));
    }
}
