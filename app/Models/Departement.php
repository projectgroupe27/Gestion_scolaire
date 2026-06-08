<?php

namespace App\Models;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Departement extends Model
{
    protected $fillable = ['nom', 'personnel_id'];

    public function filieres(): HasMany
    {
        return $this->hasMany(Filiere::class);
    }


    public function personnel(): BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
