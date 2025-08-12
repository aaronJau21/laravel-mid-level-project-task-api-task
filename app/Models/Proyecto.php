<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proyecto extends Model
{
    protected $primaryKey = 'uuid';
    protected $keyType = 'string';
    protected  $table = 'proyectos';
    protected $fillable = [
        'name',
        'description',
        'status'
    ];


    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'proyecto_uuid', 'uuid');
    }
}
