<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'folder_id',
        'juz_text',
        'day_text',
        'face_text',
        'type',
        'review_faces',
        'days',
    ];

    public const TYPE_JUZ = 0;
    public const TYPE_SURAH = 1;

    protected $casts = [
        'type' => 'integer',
    ];

    public function juzs()
    {
        return $this->belongsToMany(Juz::class);
    }

    public function surahRows()
    {
        return $this->hasMany(ReviewPlanSurah::class);
    }

    /**
     * Selected Surah numbers (parts.rank), ascending.
     *
     * @return array<int>
     */
    public function surahNumbers(): array
    {
        return $this->surahRows()->orderBy('surah')->pluck('surah')->map(fn ($s) => (int) $s)->all();
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }
}
