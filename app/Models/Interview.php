<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    protected $fillable = [
        'application_id',
        'interviewer_id',
        'scheduled_at',
        'method',
        'location_details',
        'score',
        'notes',
        'is_conducted',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'is_conducted' => 'boolean',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }
}
