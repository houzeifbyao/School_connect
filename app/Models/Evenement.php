<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'description', 'date'];

    public function parents()
    {
        return $this->belongsToMany(Parents::class, 'event_parent');
    }
}
