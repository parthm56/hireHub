<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Job;
use App\Models\Application;

class Company extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'logo',
        'website',
        'description'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }

    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(Application::class, Job::class);
    }


}
