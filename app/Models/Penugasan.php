<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penugasan extends Model
{
    use HasFactory;

    protected $fillable = ['officer_id', 'user_id', 'task_name', 'due_date', 'status', 'description'];

    public function officer(): BelongsTo
    {
        return $this->belongsTo(Officer::class);
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
