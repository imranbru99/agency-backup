<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyBackupParty extends Model
{
    protected $table = 'b0668_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'channel_name', 'money_amount', 'sequence_no'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
