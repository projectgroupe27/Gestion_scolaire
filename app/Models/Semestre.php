<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Semestre extends Model
{
    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }
}
