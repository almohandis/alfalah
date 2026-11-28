<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewPlanSurah extends Model
{
    protected $table = 'review_plan_surah';

    protected $fillable = [
        'review_plan_id',
        'surah',
    ];

    protected $casts = [
        'surah' => 'integer',
    ];
}
