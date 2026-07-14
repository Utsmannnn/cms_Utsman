<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'location',
        'city',
        'start_date',
        'end_date',
        'status_time',
        'grade',
        'image',
        'description',
        'category',
        'organizer',
        'contact',
        'registration_fee',
        'whatsapp_admin',
    ];

    /**
     * Relationship to participants.
     */
    public function participants()
    {
        return $this->hasMany(Participant::class, 'event_id');
    }

    /**
     * Boot method to delete local poster files on deletion.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($event) {
            if ($event->image && str_starts_with($event->image, '/uploads/events/')) {
                $filePath = public_path($event->image);
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
        });
    }
}
