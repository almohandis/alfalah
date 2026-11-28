<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'folder_id',
        'juz_text',
        'day_text',
        'face_text',
        'direction',
        'juz',
        'save_faces',
        'confirm_faces',
        'days',
        'is_same',
    ];
    public function juzs()
    {
        return $this->belongsToMany(Juz::class, 'juz_save_plan');
    }

    // has one folder
    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }
}
