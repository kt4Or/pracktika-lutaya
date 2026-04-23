<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_number',
        'start_point',
        'end_point',
        'price'
    ];

    public function flights() : HasMany {
        return $this->hasMany(Flight::class);
    }
}
