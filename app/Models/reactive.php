<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class reactive extends Model
{
    protected $table = 'reactive_tb';
    protected $fillable = [
        'reactive','age','gender','address','remarks','reactive_date','react_type'
    ];
    use HasFactory;
}
