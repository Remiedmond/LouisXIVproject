<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Personnage extends Model
{
    use HasFactory;

    protected $fillable = [
    'nom',
    'dates',
    'role',
    'biographie',
    'image_path',
    'pere_id',
    'mere_id'
];


    public function pere(): BelongsTo
    {
        return $this->belongsTo(Personnage::class, 'pere_id');
    }

    public function mere(): BelongsTo
    {
        return $this->belongsTo(Personnage::class, 'mere_id');
    }
    public function enfantsDuPere(): HasMany
    {

        // Voici l'approche la plus robuste : on définit deux relations et on crée un "Accesseur" (merci l'ia).

        // Si je suis un homme, mes enfants m'ont comme pere_id
        return $this->hasMany(Personnage::class, 'pere_id');
    }

    // Relation auxiliaire pour les femmes
    public function enfantsDeLaMere(): HasMany
    {
        return $this->hasMany(Personnage::class, 'mere_id');
    }

    public function getTousLesEnfantsAttribute()
    {
         return $this->enfantsDuPere->merge($this->enfantsDeLaMere);
    }


    // Frères et soeurs = ceux qui ont le même père OU la même mère que moi, sauf moi.
    public function getFratrieAttribute()
    {
        return Personnage::where(function ($query) {
                // Si j'ai un père, cherche ceux qui ont le même
                if ($this->pere_id) {
                    $query->orWhere('pere_id', $this->pere_id);
                }
                // Si j'ai une mère, cherche ceux qui ont la même
                if ($this->mere_id) {
                    $query->orWhere('mere_id', $this->mere_id);
                }
            })
            ->where('id', '!=', $this->id) // Exclure moi-même
            ->get();
    }


    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function isLikedBy($user)
    {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }

}

