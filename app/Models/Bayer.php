<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bayer extends Model
{
    use HasFactory;
    protected $fillable= ['name','adres','email','gender', 'phone','bdate'];
}
