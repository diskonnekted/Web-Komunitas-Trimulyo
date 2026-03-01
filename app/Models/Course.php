<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function sections()
    {
        return $this->hasMany(CourseSection::class)->orderBy('position');
    }

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class)->orderBy('position');
    }
}
