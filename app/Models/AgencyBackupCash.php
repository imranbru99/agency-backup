<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyBackupCash extends Model
{
    protected $table = 'b0668_cash';

    protected $fillable = ['payer_name', 'issued_on', 'method_name', 'money_state', 'reference_code', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean'];
}
