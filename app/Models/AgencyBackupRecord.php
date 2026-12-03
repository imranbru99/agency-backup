<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyBackupRecord extends Model
{
    protected $table = 'b0668_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'matter_note', 'approved_flag', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'approved_flag' => 'boolean'];
}
