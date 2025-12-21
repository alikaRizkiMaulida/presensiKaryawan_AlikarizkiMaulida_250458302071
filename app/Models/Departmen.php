<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departmen extends Model
{
    protected $table = 'departmens';

    protected $fillable = [
        'kd_department',
        'name_department',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'departmen_id');
    }
}
