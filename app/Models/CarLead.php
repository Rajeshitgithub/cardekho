<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarLead extends Model
{
     protected $fillable = [
        'name',
        'phone',
        'email',
        'budget',
        'body_type',
        'brand',
        'model',
    ];
}
