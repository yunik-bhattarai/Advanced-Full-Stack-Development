<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index()
    {
        $user = auth()->user();

        // Admins can see all courses.
        // Normal users can see only their own courses.
        $courses = $user->role === 'admin'
            ? Course::all()
            : $user->courses;

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    /**
     * Search courses using AJAX.
     */
    public function search(Request $request)
    {
        $user = $request->user();

        // Start with all courses for admins.
        // Normal users can search only their own courses.
        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // Filter courses by name.
        $search = $request->input('search', '');

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $courses = $query->get()->map(function (Course $course) use ($user) {
            $courseData = $course->toArray();
            $courseData['can_manage'] = $user->can('manage-course', $course);

            return $courseData;
        });

        // Return matching courses as JSON.
        return response()->json($courses);
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        return view('course.create');
    }

    /**
     * Store a newly created course.
     */
    public function store(StoreCourseRequest $request)
    {
        // Automatically assign the logged-in user as the owner.
        $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    /**
     * Display a specific course.
     */
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    /**
     * Show the form for editing a course.
     */
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    /**
     * Update a course.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    /**
     * Delete a course.
     */
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
