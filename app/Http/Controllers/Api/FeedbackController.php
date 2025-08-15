<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\SubChapterFavorite;
use Illuminate\Support\Facades\Validator;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'feedback_for_type' => 'required|in:note,clinical_scenario,past_paper',
            'feedback_for_id' => 'required|integer',
            'type' => 'required|in:correction,suggestion',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => $validator->errors()->first()
            ]);
        }

         // Check if the feedback already exists
        $existingFeedback = Feedback::where('user_id', $user->id)
            ->where('feedback_for_type', $request->feedback_for_type)
            ->where('feedback_for_id', $request->feedback_for_id)
            ->where('type', $request->type)
            ->first();

        if ($existingFeedback) {
            return response()->json([
                'status' => 'exists',
                'message' => 'This feedback is already created.'
            ]);
        }

        $feedback = Feedback::create([
            'user_id' => $user->id,
            'feedback_for_type' => $request->feedback_for_type,
            'feedback_for_id' => $request->feedback_for_id,
            'type' => $request->type,
            'message' => $request->message,
        ]);

        return response()->json([
            'status' => 'valid',
            'message' => 'Feedback submitted successfully.',
            'data' => $feedback
        ]);
    }

     public function favorites()
    {
        try {
            $sub_chapters = SubChapterFavorite::select('id', 'sub_chapter_id','is_favorite')
                ->where('is_favorite', 1)
                ->orderBy('created_at', 'asc')
                ->get();

            $data = [];
            foreach ($sub_chapters as $subChapter) {

                 $data[] = [
                    'id'        => $subChapter->id,
                    'title'     => $subChapter->subChapter->title,
                    'sub_title' => optional($subChapter->subChapter->chapter)->chapter_type_label . ' - Chapter ' . $subChapter->subChapter->order_index,
                ];
            }

            return response()->json([
                'status'  => 'valid',
                'message' => 'Favorites fetched successfully',
                'data'    => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function favoriteCreate(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'sub_chapter_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => $validator->errors()->first()
            ]);
        }

        // Check if the favorite already exists
        $existingFavorite = SubChapterFavorite::where('user_id', $user->id)
            ->where('sub_chapter_id', $request->sub_chapter_id)
            ->first();

        if ($existingFavorite) {
            return response()->json([
                'status' => 'exists',
                'message' => 'This chapter is already marked as favorite.'
            ]);
        }

        $fav = SubChapterFavorite::create([
            'user_id' => $user->id,
            'sub_chapter_id' => $request->sub_chapter_id,
        ]);      

        return response()->json([
            'status' => 'valid',
            'message' => 'Favorite created successfully.'
        ]);
    }

    public function favoriteDelete(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'sub_chapter_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => $validator->errors()->first()
            ]);
        }

        // Check if the favorite exists
        $existingFavorite = SubChapterFavorite::where('user_id', $user->id)
            ->where('sub_chapter_id', $request->sub_chapter_id)
            ->first();

        if (!$existingFavorite) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'This chapter is not marked as favorite.'
            ]);
        }

        // Delete the favorite
        $existingFavorite->delete();     

        return response()->json([
            'status' => 'valid',
            'message' => 'Favorite removed successfully.'
        ]);
    }


}
