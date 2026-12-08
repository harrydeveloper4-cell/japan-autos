<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuyingProcess extends Model
{
    protected $fillable = [
        'icon',
        'title',
        'message',
        'tips',
    ];
}
