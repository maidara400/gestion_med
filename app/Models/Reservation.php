<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
   
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'date_reservation',
        'heure_reservation',
        'statut',
        'commentaire',
    ];

    // ajout de relations

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function service(){
        return $this->belongsTo(Service::class);
    }
}
