<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Ito ang kailangan para gumana ang pag-save ng fields
    protected $fillable = [
        'student_id', 
        'full_name', 
        'course', 
        'year_level', 
        'email_address'
    ];
}