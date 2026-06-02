<?php

namespace App\Services;

use App\Repositories\CourseRepository;

class CourseService
{
    protected $courseRepository;

    public function __construct(CourseRepository $courseRepository)
    {
        $this->courseRepository = $courseRepository;
    }

    public function createCourse(array $data)
    {
        return $this->courseRepository->create($data);
    }

    public function enrollUserInCourse(array $data)
{
    $course = $this->courseRepository->find($data['course_id']);

    if (!$course) {
        throw new \Exception("Course not found in system.");
    }

    return $this->courseRepository->attachUser(
        $course, 
        $data['user_id'], 
        $data['role_in_course']
    );
}
}