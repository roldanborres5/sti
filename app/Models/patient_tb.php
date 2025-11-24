<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class patient_tb extends Model
{
    public $timestamps = false;
    protected $table = 'patient_tb';
    protected $guarded = [];
    protected $primaryKey = 'patient_id';
    use HasFactory;
}
