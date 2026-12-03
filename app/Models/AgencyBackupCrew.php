<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyBackupCrew extends Model
{
    protected $table = 'b0668_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'hired_on', 'hours_week', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
