<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    /** @use HasFactory<\Database\Factories\FormationFactory> */
    use HasFactory;

    public function etudiants (){
        return $this->hasMany(Etudiant::class,'codeForm','codeForm');
    }

    public function specialites(){
        return $this->hasMany(Specialite::class , 'codeForm','codeForm');
    }

    public function session(){
        return $this->belongsTo(Sessione::class , 'codeSess' , 'codeSess');
    }

}
