<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryManagerRecord extends Model
{
    protected $table = 'b0378_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'class_note', 'location_name', 'tax_amount'];

    protected $casts = ['session_on' => 'date', 'tax_amount' => 'decimal:2'];
}
