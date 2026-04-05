<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'name',
        'competition',
        'position',
        'student_id',
        'birth_date',
        'gender'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'attendance' => 'boolean',
    ];

    // Relationship dengan Team
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    // Get age from birth_date
    public function getAgeAttribute()
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }

    // Get gender label
    public function getGenderLabelAttribute()
    {
        return $this->gender === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function attendances()
{
    return $this->hasMany(Attendance::class, 'team_member_id');
}
}