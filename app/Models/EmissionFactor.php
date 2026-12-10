<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmissionFactor extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'category',
        'unit',
        'factor'
    ];

    public function activities()
    {
        return $this->hasMany(EmissionActivity::class);
    }
}
