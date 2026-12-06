<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function index(Request $request)
    {
        // Admins see every course; users see only their own
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->with('user')->latest()->get();

        return view('courses.index', compact('courses'));
    }

    public function search(Request $request)
    {
        // Extract the search parameter
        $search = trim((string) $request->query('search', ''));

        // Admins search all courses; normal users only their own
        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        // Match course names containing the search term
        $courses = $query->with('user')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->latest()
            ->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');

        // user_id is never taken from the browser: the relationship sets it
        $request->user()->courses()->create($data);

        return redirect()->route('courses.index')->with('success', 'Course created!');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Course updated!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted!');
    }
}
