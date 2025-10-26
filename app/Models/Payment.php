<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['stagiaire_id', 'date', 'amount', 'method'];
    protected $casts = [
        'date' => 'date',
    ];    
    public function stagiaire()
    {
        return $this->belongsTo(Stagiaire::class);
    }
}
