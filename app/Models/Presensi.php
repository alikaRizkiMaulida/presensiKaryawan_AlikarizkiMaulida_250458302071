<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $table = 'presensis';

    protected $fillable = [
        'user_id',
        'location_id',
        'jam_masuk',
        'jam_keluar',
        'photo_masuk',
        'photo_keluar',
        'permission',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Konfigurasi Lokasi
    public function location()
    {
        return $this->belongsTo(Config_location::class, 'location_id');
    }
}