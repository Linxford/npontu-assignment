<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'user_id',
        'previous_status',
        'new_status',
        'previous_remarks',
        'new_remarks',
        'user_name',
        'user_email',
        'ip_address',
        'user_agent',
        'logged_at'
    ];

    protected $casts = [
        'logged_at' => 'datetime',
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}