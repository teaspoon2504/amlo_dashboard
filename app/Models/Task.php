<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'kategori', 'periode', 'tag', 'source', 'target',
        'due_label', 'progress', 'status', 'keterangan', 'feedback', 'kanpus_feedback',
    ];
}
