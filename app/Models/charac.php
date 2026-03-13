<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class charac extends Model
{
    protected $table = 'characters';
    protected $fillable = ['name', 'power', 'universe'];
}
