<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'raison_sociale',
        'secteur',
        'ville',
        'adresse',
        'telephone',
        'email',
    ];

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }
}
