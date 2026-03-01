<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'rules' => 'array',
    ];

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function awards()
    {
        return $this->hasMany(Award::class);
    }

    public function news()
    {
        return $this->hasMany(News::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function contactPerson()
    {
        return $this->belongsTo(User::class, 'contact_user_id');
    }
}
