<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caracteristica extends Model
{
    use HasFactory;

    public function categoria(){
        return $this->hasOne(Categoria::class);
    }

    public function marca(){
        return $this->hasOne(Marca::class);
    }

    public function presentacione(){
        return $this->hasOne(Presentacione::class);
    }

    protected $fillable = ['nombre','descripcion'];

    protected $dispatchesEvents = [
        'created' => \App\Events\ModelCreated::class,
        'updated' => \App\Events\ModelUpdated::class,
        'deleted' => \App\Events\ModelDeleted::class,
    ];
}

