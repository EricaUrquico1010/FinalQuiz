<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stud_mngt extends Model
{
     Use HasFactory;
    protected $table = 'stud_tbl';
    protected $primarykey = 'id';

    protected $fillable = [
        'fname',
        'lname',
        'midname',
        'add',
        'dob'
        
    ];

}
