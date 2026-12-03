<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryManagerParty extends Model
{
    protected $table = 'b0378_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'credit_ok', 'money_amount'];

    protected $casts = ['active_student' => 'boolean', 'credit_ok' => 'boolean', 'money_amount' => 'decimal:2'];
}
