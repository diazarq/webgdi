<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramTestimoni extends Model
{
    use HasFactory;

    protected $table = 'program_testimonis';

    protected $fillable = [
        'program',
        'subprogram_slug',
        'program_name',
        'name',
        'role',
        'quote',
        'photo_url',
        'urutan',
        'status',
    ];

    /**
     * Daftar sub-program resmi per pilar untuk pilihan form admin.
     */
    public static function subprogramOptions(): array
    {
        return [
            'budaya' => [
                'wakaf-hibah'       => 'Wakaf & Hibah',
                'peace-qurban'      => 'Peace Qurban',
                'hadiah-guru-ngaji' => 'Hadiah Guru Ngaji & Honorer',
                'sedekah-alquran'   => "Sedekah Al-Qur'an",
                'bandung-berdzikir' => 'Bandung Berdzikir',
            ],
            'cinta' => [
                'cinta-bersama'  => 'Cinta Bersama',
                'cinta-bersatu'  => 'Cinta Bersatu',
                'cinta-bergerak' => 'Cinta Bergerak',
                'insan-kreatif'  => 'Insan Kreatif',
            ],
            'senyum' => [
                'senyum-bahagia' => 'Senyum Bahagia',
                'senyum-taqwa'   => 'Senyum Taqwa',
                'jumat-berbagi'  => 'Jumat Berbagi',
            ],
        ];
    }

    /**
     * Format array testimoni agar kompatibel dengan view pilar & sub-program.
     */
    public function toWebsiteArray(): array
    {
        $photo = ($this->photo_url && file_exists(public_path($this->photo_url)))
            ? asset($this->photo_url)
            : asset('website/assets/images/testimonial/testimonial-two-client-img-1.jpg');

        return [
            'slug'         => $this->subprogram_slug ?: $this->program,
            'program_name' => $this->program_name,
            'quote'        => $this->quote,
            'name'         => $this->name,
            'role'         => $this->role ?: '',
            'photo'        => $photo,
            'url'          => $this->subprogram_slug ? url('/' . $this->subprogram_slug) : url('/' . $this->program),
        ];
    }
}
