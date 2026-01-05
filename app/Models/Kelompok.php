<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    use HasFactory;

    protected $table = 'kelompoks';

    protected $fillable = [
        'nama'
    ];
    
    public function electricPoles()
    {
        return $this->hasMany(ElectricPole::class, 'kelompok_id');
    }
}