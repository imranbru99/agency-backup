<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyBackupSupply extends Model
{
    protected $table = 'b0668_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'min_order', 'quality_ok', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
