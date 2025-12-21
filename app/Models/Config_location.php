<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Config_location extends Model
{
    protected $table = 'config_locations';

    protected $fillable = [
        'radius',
        'latitude',
        'longitude',
    ];

    // Lokasi bisa dipakai di presensi
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'lokasi_id');
    }
}
