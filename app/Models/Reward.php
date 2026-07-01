<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'xp_required',
        'stock',
        'image',
        'is_active',
    ];

    public function claims()
    {
        return $this->hasMany(RewardClaim::class);
    }
}