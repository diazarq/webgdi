<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramTimeline extends Model
{
    use HasFactory;

    protected $table = 'program_timelines';

    protected $fillable = [
        'program',
        'metric',
        'unit',
        'title',
        'desc',
        'photo_url',
        'urutan',
        'status',
    ];
}
