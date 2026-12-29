<?php

/**
 * Model kegiatan kampus. Mengatur kolom yang boleh diisi, konversi tanggal, daftar status, dan relasi ke organisasi.
 */


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    public const STATUSES = ['terjadwal' => 'Terjadwal', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];

    protected $fillable = ['name', 'organization_id', 'description', 'starts_on', 'starts_at', 'location', 'status', 'poster'];
    protected $casts = ['starts_on' => 'date'];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
