<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'alamat',
        'jenis_kelamin',
        'jabatan',
        'email',
        'password',
        'role',
    ];

    // Relasi ke tabel karyawan (1 user punya 1 data karyawan)
    public function employees()
    {
        return $this->hasOne(Employee::class, 'user_id');
    }

    // Relasi ke presensi (1 user banyak presensi)
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'user_id');
    }

    // Relasi ke pengajuan izin (1 user banyak izin)
    public function permission()
    {
        return $this->hasMany(Permission::class, 'user_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function karyawan()
    {
        return $this->hasOne(Employee::class, 'user_id');
    }
}
