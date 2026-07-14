<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'role',
        'name',
        'phone',
        'email',
    ];

    /**
     * Relationship to registrations/participants.
     */
    public function participants()
    {
        return $this->hasMany(Participant::class, 'member_id', 'nim');
    }
}
