<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'course_code', 'description', 'start_date', 'capacity'];

    public function users()
{
    return $this->belongsToMany(User::class, 'course_user')
                ->withPivot('role_in_course')
                ->withTimestamps();
}
}
