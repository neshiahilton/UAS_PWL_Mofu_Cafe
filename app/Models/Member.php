<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'members';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'points',
    ];
    
    public function getPointsValueAttribute()
    {
        return $this->points * 1000; // Asumsi 1 Poin = 1.000 Rupiah
    }
}