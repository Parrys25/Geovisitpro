<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendedor extends Model
{
    protected $table = 'ubicaciones';
    protected $fillable = ['vendedor', 'lat', 'lng'];
    public $timestamps = false;
}
