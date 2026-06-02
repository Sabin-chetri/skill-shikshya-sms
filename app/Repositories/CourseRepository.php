<?php

namespace App\Repositories;

use App\Models\Course;

class CourseRepository
{
    public function create(array $data)
    {
        return Course::create($data);
    }

    public function find(int $id)
    {
        return Course::find($id);
    }

    public function attachUser(Course $course, int $userId, string $role)
    {
        return $course->users()->attach($userId, [
            'role_in_course' => $role
        ]);
    }
}