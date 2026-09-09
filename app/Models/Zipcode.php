<?php

namespace App\Models;

use Database\Factories\ZipcodeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zipcode extends Model
{
    /** @use HasFactory<ZipcodeFactory> */
    use HasFactory;

    protected $primaryKey = 'zipcode';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['zipcode', 'city', 'state'];
}
