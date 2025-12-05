<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $fillable = ['user_id', 'personnage_id', 'body'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
