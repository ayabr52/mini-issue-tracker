<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        return Comment::with(['user', 'issue'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => 'required|string',
            'issue_id' => 'required|exists:issues,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $comment = Comment::create($validated);

        return response()->json($comment, 201);
    }

    public function show(Comment $comment)
    {
        return $comment->load(['user', 'issue']);
    }

    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'body' => 'sometimes|required|string',
        ]);

        $comment->update($validated);

        return response()->json($comment);
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return response()->json(null, 204);
    }
}

