<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffsetAction extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'type',
        'quantity',
        'offset_kg',
        'points_earned',
        'action_date',
        'notes',
    ];

    protected $casts = ['action_date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
