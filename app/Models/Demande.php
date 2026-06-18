<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $fillable = [
        'user_id', 'nom', 'prenom', 'lieu_naissance', 'date_naissance',
        'numero_telephone', 'cni_path', 'motif_demande', 'statut',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transitionsAutorisees(): array
    {
        return match($this->statut) {
            'En attente' => ['En cours', 'Rejetée'],
            'En cours'   => ['Validée', 'Rejetée'],
            default      => [],
        };
    }
}
