<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $fillable = [
        'nombre',
        'ciudadnacimiento',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
