<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubChapter;
use App\Models\Chapter;
use App\Models\Course;

class SubChapterController extends Controller
{
    public function index()
    {
        $sub_chapter = SubChapter::with(['chapter', 'contents'])->orderBy('created_at', 'asc')->get();
        return view('admin.sub_chapters.index', compact('sub_chapter'));
    }

    public function create()
    {
        $courses = Course::where('is_active', true)->get();
        $chapters = Chapter::get();
        return view('admin.sub_chapters.create', compact('courses','chapters'));
    }

    // Add this to your SubChapterController
    public function getChapters(Request $request)
    {
        $chapters = Chapter::where('course_id', $request->course_id)
                            ->where('chapter_type', $request->chapter_type)
                            ->get();

        return response()->json($chapters);
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'chapter_id' => 'required|exists:chapters,id',
            'order_index' => 'required|integer',
            'is_free' => 'required',
            'is_favorite' => 'required',
        ]);
        
        SubChapter::create($data);
        
        notification(auth()->id(), $request->course_id);
        
        return redirect()->route('admin.sub_chapters.index')->with('success', 'Sub Chapter created successfully.');
    }

    public function edit(SubChapter $sub_chapter)
    {
        $courses = Course::where('is_active', true)->get();
        $chapters = Chapter::get();
        return view('admin.sub_chapters.edit', compact('sub_chapter','courses','chapters'));
    }

    public function update(Request $request, SubChapter $sub_chapter)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'chapter_id' => 'required|exists:chapters,id',
            'order_index' => 'required|integer',
            'is_free' => 'required',
            'is_favorite' => 'required',
        ]);

        $sub_chapter->update($data);
        return redirect()->route('admin.sub_chapters.index')->with('success', 'Sub Chapter updated successfully.');
    }

    public function destroy(SubChapter $sub_chapter)
    {
        $sub_chapter->delete();
        return redirect()->route('admin.sub_chapters.index')->with('success', 'Sub Chapter deleted successfully.');
    }
}
