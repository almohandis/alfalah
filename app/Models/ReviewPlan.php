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
        'review_faces',
        'days',
    ];

    public function juzs()
    {
        return $this->belongsToMany(Juz::class);
    }
    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }
}
