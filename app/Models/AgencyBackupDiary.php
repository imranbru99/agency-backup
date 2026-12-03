<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyBackupDiary extends Model
{
    protected $table = 'b0668_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'attachment_ref', 'minutes_spent', 'diary_note', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date'];
}
