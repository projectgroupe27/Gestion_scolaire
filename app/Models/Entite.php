<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entite extends Model
{
    protected $fillable = [
        'nom',
        'code',
        'sigle',
        'description'];

    public function filieres(): HasMany
    {
        return $this->hasMany(Filiere::class);
    }

    public function departements()
    {
        return $this->hasManyThrough(
            Departement::class,
            Filiere::class,
            'entite_id',
            'id',
            'id',
            'departement_id'
        );
    }

    
}