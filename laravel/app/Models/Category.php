<?php

/**
 * Model kategori organisasi. Menyimpan nama/deskripsi kategori serta relasi ke organisasi.
 */


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    public function organizations()
    {
        return $this->hasMany(Organization::class);
    }
}
