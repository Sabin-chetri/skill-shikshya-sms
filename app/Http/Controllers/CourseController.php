<?php

namespace App\Http\Controllers;

use App\Services\CourseService;
use Exception;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreCourseRequest; 
use App\Http\Requests\EnrollUserRequest;

class CourseController extends Controller
{
    protected $courseService;

    // Inject our Service class automatically
    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    public function store(StoreCourseRequest $request): JsonResponse
    {
        $course = $this->courseService->createCourse($request->validated());

        return response()->json([
            'message' => 'Course created successfully',
            'course' => $course
        ], 201);
    }

   public function enroll(EnrollUserRequest $request): JsonResponse
    {
        try {
            $this->courseService->enrollUserInCourse($request->validated());
            return response()->json([
                'message' => 'User enrolled into course roster successfully'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }
}