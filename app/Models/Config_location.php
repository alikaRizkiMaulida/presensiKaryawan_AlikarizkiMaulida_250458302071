<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Config_location extends Model
{
    protected $table = 'config_locations';

    protected $fillable = [
        'nama_lokasi',
        'is_active',
        'radius',
        'latitude',
        'longitude',
    ];

    // Lokasi bisa dipakai di presensi
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'location_id');
    }
}
