<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryManagerCrew extends Model
{
    protected $table = 'b0378_crew';

    protected $fillable = ['skill_name', 'review_on', 'badge_code', 'emergency_name', 'hourly_rate', 'hired_on'];

    protected $casts = ['review_on' => 'date', 'hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
