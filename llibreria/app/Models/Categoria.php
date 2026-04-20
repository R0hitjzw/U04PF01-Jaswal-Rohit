<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categories';
    protected $fillable = ['nom'];

    public function llibres()
    {
        return $this->hasMany(Llibre::class);
    }
}