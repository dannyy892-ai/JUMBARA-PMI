<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'team_member_id',
        'date',
        'status',
        'check_in_time'
    ];

    public function member()
    {
        return $this->belongsTo(TeamMember::class, 'team_member_id');
    }
}
