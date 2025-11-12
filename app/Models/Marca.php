<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    use HasFactory;

    protected $fillable = ['caracteristica_id'];

    protected $casts = [
        'caracteristica_id' => 'integer',
    ];

    // Mapeo de eventos a sus respectivos listeners
    protected $dispatchesEvents = [
        'created' => \App\Events\ModelCreated::class,
        'updated' => \App\Events\ModelUpdated::class,
        'deleted' => \App\Events\ModelDeleted::class,
    ];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    public function caracteristica()
    {
        return $this->belongsTo(Caracteristica::class);
    }
}
