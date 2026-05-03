<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobCategory extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'count'];

    public function tasks(): HasMany
    {
        return $this->hasMany(JobCategoryTask::class);
    }
}
