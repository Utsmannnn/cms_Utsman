<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'event_id',
        'ktm_path',
        'status',
    ];

    /**
     * Relationship to Event.
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Relationship to Member.
     */
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'nim');
    }
}
