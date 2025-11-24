<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class treatment extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'treatment_tb';
    protected $primaryKey = 'treatment_id';
    protected $fillable= [
        'client_treatment_no','date_visit','type_visit','diagnosis','type_sti','cervical',
        'urethral','viganal','wet','tpha','treated','counseled','referred','next_date_visit','rpr',
        'syphilis','hiv','hepatitis','slide_number'
    ];
}
