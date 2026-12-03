<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryManagerCash extends Model
{
    protected $table = 'b0378_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'due_on', 'tax_amount', 'paid_amount'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
