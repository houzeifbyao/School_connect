<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;



class Parents extends Authenticatable
{
    use HasFactory;
 // Indique à Eloquent les colonnes pouvant être modifiées
    protected $fillable = [
        'nom',
        'prenom',
        'nbenfants',
        'nomEcole',
        'email',
        'tel',


    ];
    // Indique à Eloquent les colonnes qui doivent être cachées
    protected $hidden = [
        'tel', 'remember_token',
    ];

    public function events()
    {
        return $this->belongsToMany(Evenement::class, 'event_parent');
    }


}
