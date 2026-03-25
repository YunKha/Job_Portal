<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'job_id',
        'candidate_id',
        'resume_url',
        'resume_file',
        'cover_letter',
        'status',
    ];

    public function job()
    {
        return $this->belongsTo(JobListing::class, 'job_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function user()
    {
        return $this->hasOneThrough(
            User::class,
            Candidate::class,
            'id',           // candidates.id
            'id',           // users.id
            'candidate_id', // applications.candidate_id
            'user_id'       // candidates.user_id
        );
    }

    public function interview()
    {
        return $this->hasOne(Interview::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-100',
            'applied' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-100',
            'reviewed' => 'bg-cyan-50 text-cyan-700 ring-1 ring-cyan-100',
            'screening' => 'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-100',
            'interview' => 'bg-purple-50 text-purple-700 ring-1 ring-purple-100',
            'accepted' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100',
            'rejected' => 'bg-red-50 text-red-600 ring-1 ring-red-100',
            default => 'bg-gray-50 text-gray-600 ring-1 ring-gray-200',
        };
    }
}
