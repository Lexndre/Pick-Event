<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class CoursesController extends Controller
{
    public function indexCourses(): View {
        $courses = Course::paginate(9);

        return view('courses.index', ['courses' => $courses]);
    }

    public function showCourses($slug): View {
        $course = Course::where('slug', $slug)->first();

        return view('courses.show', ['course' => $course]);
    }
}
