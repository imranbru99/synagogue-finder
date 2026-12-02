<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShulCard extends Model
{
    protected $table = 'shul_cards';

    protected $fillable = ['shul_name', 'nusach', 'city_name', 'shabbat_minyan', 'checked_on', 'visited', 'note'];

    protected $casts = ['checked_on' => 'date', 'visited' => 'boolean'];
}
