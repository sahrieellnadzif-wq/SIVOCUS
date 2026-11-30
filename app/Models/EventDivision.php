<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventDivision extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'target_quota',
        'job_description',
        'special_requirements',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function applicationsFirstChoice()
    {
        return $this->hasMany(Application::class, 'division_first_choice_id');
    }
}
