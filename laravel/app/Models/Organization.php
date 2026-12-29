<?php

/**
 * Model organisasi/UKM. Menghubungkan organisasi dengan kategori dan seluruh kegiatan yang dimilikinya.
 */


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = ['name', 'category_id', 'description'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
