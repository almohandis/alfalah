<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
    ];

    // has many save plans
    public function savePlans()
    {
        return $this->hasMany(SavePlan::class);
    }
    // has many review plans
    public function reviewPlans()
    {
        return $this->hasMany(ReviewPlan::class);
    }
}
