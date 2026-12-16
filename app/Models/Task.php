<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // Champs qu'on a le droit de remplir via create() / update()
    protected $fillable = ['title', 'done'];

    protected $casts = ['done' => 'boolean'];

    // Une tâche appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
