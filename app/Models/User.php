<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'name',
        'direccion',
        'celular',
    ];

    public function copies()
    {
        return $this->belongsToMany(Copy::class);
    }
}
