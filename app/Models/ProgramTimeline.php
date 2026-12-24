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
        'program_dokumentasi_id',
        'date_label',
        'metric',
        'unit',
        'title',
        'desc',
        'photo_url',
        'urutan',
        'status',
    ];

    public function dokumentasi()
    {
        return $this->belongsTo(ProgramDokumentasi::class, 'program_dokumentasi_id');
    }
}
