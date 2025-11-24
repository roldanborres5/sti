<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tally extends Model
{
    protected $table = 'tally_tb';
    protected $fillable = [
        'category','type','tally', 'tally_date'
    ];
    use HasFactory;
}
