<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_name',
        'email',
        'mentor_name',
        'mentor_phone',
        'level',
        'member_count',
        'status',
        'rejection_reason',
        'qr_code',
        'group_number',
        'attendance'
    ];

    protected $casts = [
        'attendance' => 'boolean',
    ];

    // Relationship dengan User (Ketua)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getQueueNumberAttribute()
{
    // Urutan dinamis berdasarkan antrian daftar:
    // lebih dulu created_at, kalau sama pakai tie-breaker id
    return static::where('created_at', '<', $this->created_at)
        ->orWhere(function ($q) {
            $q->where('created_at', $this->created_at)
              ->where('id', '<=', $this->id);
        })
        ->count(); // sudah 1-based (ikut termasuk dirinya sendiri)
}

    // Relationship dengan TeamMembers
    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }

    // Relationship dengan Documents
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    // Get specific document type
    public function getDocument($type)
    {
        return $this->documents()->where('type', $type)->first();
    }

    // Check if team is approved
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    // Check if team is pending
    public function isPending()
    {
        return $this->status === 'pending';
    }

    // Check if team is rejected
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function leader()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
