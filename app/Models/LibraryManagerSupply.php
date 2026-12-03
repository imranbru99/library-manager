<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryManagerSupply extends Model
{
    protected $table = 'b0378_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'pack_qty', 'next_delivery', 'min_order', 'quality_ok'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
