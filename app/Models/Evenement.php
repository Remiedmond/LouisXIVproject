<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    protected $fillable = ['titre', 'description', 'date_evenement', 'image_path'];

    protected $casts = [
        'date_evenement' => 'date',
    ];

    
}
