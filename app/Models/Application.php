<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'registration_number',
        'user_id',
        'event_id',
        'division_first_choice_id',
        'division_second_choice_id',
        'current_semester',
        'study_program',
        'faculty',
        'motivation',
        'organizational_experience',
        'portfolio_link',
        'ktm_file_path',
        'krs_file_path',
        'photo_file_path',
        'commitment_letter_path',
        'status',
        'berkas_reviewer_id',
        'berkas_review_notes',
        'berkas_reviewed_at',
    ];

    protected $casts = [
        'berkas_reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function firstChoiceDivision()
    {
        return $this->belongsTo(EventDivision::class, 'division_first_choice_id');
    }

    public function secondChoiceDivision()
    {
        return $this->belongsTo(EventDivision::class, 'division_second_choice_id');
    }

    public function interview()
    {
        return $this->hasOne(Interview::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'berkas_reviewer_id');
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'menunggu_berkas' => ['label' => 'Menunggu Review Berkas', 'class' => 'bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800/60'],
            'lolos_berkas' => ['label' => 'Lolos Seleksi Berkas', 'class' => 'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800/60'],
            'tidak_lolos_berkas' => ['label' => 'Tidak Lolos Berkas', 'class' => 'bg-red-100 text-red-800 border-red-300 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800/60'],
            'menunggu_wawancara' => ['label' => 'Jadwal Wawancara Ditentukan', 'class' => 'bg-purple-100 text-purple-800 border-purple-300 dark:bg-purple-950/60 dark:text-purple-300 dark:border-purple-800/60'],
            'lolos_wawancara' => ['label' => 'DITERIMA FINAL (Lolos)', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-300 font-bold dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800/60'],
            'tidak_lolos_wawancara' => ['label' => 'Belum Lolos Wawancara', 'class' => 'bg-zinc-100 text-zinc-800 border-zinc-300 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700'],
            default => ['label' => 'Proses', 'class' => 'bg-gray-100 text-gray-800 border-gray-300 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700'],
        };
    }
}
