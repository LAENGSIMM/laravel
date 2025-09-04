<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    //Identify this model use for table students
    protected $table = 'student';
    //allow to user can input data to table
    protected $fillable=[
        'name',
        'email',
        'dob',
        'address',
        'major'
    ];
}
