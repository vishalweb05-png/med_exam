<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chapter;
use App\Models\Course;

class ChapterController extends Controller
{
    public function index()
    {
        $chapter = Chapter::with('course')->orderBy('created_at', 'asc')->get();
        return view('admin.chapters.index', compact('chapter'));
    }

    public function create()
    {
        $courses = Course::where('is_active', true)->get();
        return view('admin.chapters.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'chapter_type' => 'required',
            'order_index' => 'required|integer',
            //'is_free' => 'required',
        ]);

        // Add question + answer to chapter_content if type is reasoning_question
        if ($request->chapter_type === 'reasoning_question') {
            $data['chapter_content'] = json_encode([
                'question' => $request->input('question'),
                'answer' => $request->input('answer')
            ]);
        }

        Chapter::create($data);
        return redirect()->route('admin.chapters.index')->with('success', 'Chapter created successfully.');
    }

    public function edit(Chapter $chapter)
    {
        $courses = Course::where('is_active', true)->get();
        return view('admin.chapters.edit', compact('chapter','courses'));
    }

    public function update(Request $request, Chapter $chapter)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'chapter_type' => 'required',
            'order_index' => 'required|integer',
            //'is_free' => 'required',
            'question' => 'nullable|string',
            'answer' => 'nullable|string',
        ]);

        // Handle chapter_content based on type
        if ($request->chapter_type === 'reasoning_question') {
            $data['chapter_content'] = json_encode([
                'question' => $request->input('question'),
                'answer' => $request->input('answer')
            ]);
        } else {
            $data['chapter_content'] = null;
        }

        $chapter->update($data);
        return redirect()->route('admin.chapters.index')->with('success', 'Chapter updated successfully.');
    }

    public function destroy(Chapter $chapter)
    {
        $chapter->delete();
        return redirect()->route('admin.chapters.index')->with('success', 'Chapter deleted successfully.');
    }
}
