<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmissionActivity extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'emission_factor_id',
        'category',
        'quantity',
        'emission_kg',
        'options',
        'activity_date',
        'notes',
    ];

    protected $casts = [
        'options' => 'array',
        'activity_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function factor()
    {
        return $this->belongsTo(EmissionFactor::class, 'emission_factor_id');
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['search'] ?? null, fn($q, $s) => $q->where(fn($w) => $w
                ->where('notes', 'like', "%$s%")
                ->orWhereHas('factor', fn($x) => $x->where('name', 'like', "%$s%"))))
            ->when($f['category'] ?? null, fn($q, $c) => $q->where('category', $c))
            ->when($f['from'] ?? null, fn($q, $d) => $q->whereDate('activity_date', '>=', $d))
            ->when($f['to'] ?? null, fn($q, $d) => $q->whereDate('activity_date', '<=', $d));
    }
}
