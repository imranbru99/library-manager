<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryManagerDiary extends Model
{
    protected $table = 'b0378_diary';

    protected $fillable = ['owner_name', 'witness_name', 'attachment_ref', 'minutes_spent', 'cost_impact', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
