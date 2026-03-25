<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'description',
        'logo',
        'website',
        'location',
    ];

    public function jobs()
    {
        return $this->hasMany(JobListing::class);
    }

    public function recruiters()
    {
        return $this->hasMany(Recruiter::class);
    }
}
