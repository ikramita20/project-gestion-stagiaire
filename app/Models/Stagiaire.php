<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Stagiaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'cin', 
        'nom', 
        'prenom', 
        'date_inscription',
        'date_naissance', 
        'num_tel', 
        'filiere',
        'date_depart', 
        'date_fin', 
        'annee',
        'note_deplome', 
        'statut'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_inscription' => 'date',
        'date_depart' => 'date',
        'date_fin' => 'date',
        'annee' => 'string',
    ];

    protected $appends = [
        'date_depart_formatted',
        'date_fin_formatted',
        'date_inscription_formatted',
        'date_naissance_formatted',
        'date_inscription_html',
        'date_naissance_html',
        'date_depart_html',
        'date_fin_html',
        'annee_formatted',
        'statut_formatted'
    ];

    public function absences()
    {
        return $this->hasMany(Absence::class)->orderBy('date', 'desc');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->orderBy('date', 'desc');
    }
    

    public function getDateInscriptionFormattedAttribute()
    {
        return $this->date_inscription ? $this->date_inscription->format('d/m/Y') : 'Non renseignée';
    }

    public function getDateNaissanceFormattedAttribute()
    {
        return $this->date_naissance ? $this->date_naissance->format('d/m/Y') : 'Non renseignée';
    }

    public function getDateDepartFormattedAttribute()
    {
        return $this->date_depart ? $this->date_depart->format('d/m/Y') : 'Non renseignée';
    }

    public function getDateFinFormattedAttribute()
    {
        return $this->date_fin ? $this->date_fin->format('d/m/Y') : 'Non renseignée';
    }

    public function getDateInscriptionHtmlAttribute()
    {
        return $this->date_inscription ? $this->date_inscription->format('Y-m-d') : '';
    }

    public function getDateNaissanceHtmlAttribute()
    {
        return $this->date_naissance ? $this->date_naissance->format('Y-m-d') : '';
    }

    public function getDateDepartHtmlAttribute()
    {
        return $this->date_depart ? $this->date_depart->format('Y-m-d') : '';
    }

    public function getDateFinHtmlAttribute()
    {
        return $this->date_fin ? $this->date_fin->format('Y-m-d') : '';
    }

    public function getAnneeFormattedAttribute()
    {
        if (!$this->annee) {
            return 'Non renseignée';
        }

        try {
            return Carbon::parse($this->annee)->format('Y');
        } catch (\Exception $e) {
            return $this->annee;
        }
    }

    public function getStatutFormattedAttribute()
    {
        return match($this->statut) {
            'admis' => 'Admis',
            'non admis' => 'Non admis',
            default => 'Non défini'
        };
    }

    public function getPeriodeStageAttribute()
    {
        return $this->date_depart_formatted.' - '.$this->date_fin_formatted;
    }
}