<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use App\Enums\JobStatusEnum;
use App\Models\Company;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Application;

class Job extends Model
{
    use SoftDeletes;

    //Booted
    protected static function booted(): vold
    {
        //Event Resigerting.
        static::creating(function ($job){
            $job->slug = Str::slug($job->title);
        });
    }

    protected $fillable = [
        'company_id',
        'category_id',
        'title',
        'slug',
        'description',
        'type',
        'status',
        'salary_min',
        'salary_max',
        'expires_at'
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'status ' => JobStatusEnum::class
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tag(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class,'job_tag');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('expires_at','>', now());
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    //Attribute;
    public function formattedSalary(): Attribute
    {
        return Attribute::make(
            get: function () {
                if(is_null($this->salary_min) && is_null($this->salary_max)) {
                    return 'Salary not disclosed';
                }

                $min = $this->salary_min ? '₹'. number_format($this->salary_min) : '';
                $max = $this->salary_max ? '₹'. number_format($this->salary_max) : '';
                if($min && $max)
                {
                    return $min.' - '.$max;
                }

                return $min ?: $max;
            }
        );
    }
}
