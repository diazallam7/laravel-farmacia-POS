<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['user_id', 'event', 'model', 'model_id', 'changes'];
    protected $casts = ['changes' => 'array'];
}
